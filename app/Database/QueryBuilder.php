<?php

namespace App\Database;

use PDO;
use PDOStatement;

class QueryBuilder {
    private PDO $conn;
    private string $columns = '*';
    private ?int $limit = null;
    private string $table;
    private array $wheres = [];

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function table(string $table): self
    {
        $this->reset();
        $this->table = $table;
        return $this;
    }

    public function select(array $columns = ['*']): self
    {
        $this->columns = implode(',', $columns);
        return $this;
    }

    // Accepts where('id', 5) as well as where('id', '>', 5)
    public function where(string $column, mixed $operator, mixed $value = null): self
    {
        if (func_num_args() === 2) {
            [$operator, $value] = ['=', $operator];
        }

        $this->wheres[] = [$column, $operator, $value];
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function get(): array
    {
        return $this->runSelect($this->limit)->fetchAll(PDO::FETCH_OBJ);
    }

    public function first(): ?object
    {
        $row = $this->runSelect(1)->fetch(PDO::FETCH_OBJ);
        return $row ?: null;
    }

    public function insert(array $data): bool
    {
        $this->ensureTableSet();
        $columns = array_keys($data);
        $placeholders = array_map(fn($col) => ":$col", $columns);

        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            implode(", ", $columns),
            implode(", ", $placeholders)
        );

        return $this->conn->prepare($sql)->execute($data);
    }

    public function update(array $data): bool
    {
        $this->ensureTableSet();

        $set = [];
        $bindings = [];
        foreach ($data as $column => $value) {
            // Prefixed so a SET value never collides with a WHERE value
            $set[] = "$column = :set_$column";
            $bindings["set_$column"] = $value;
        }

        [$where, $whereBindings] = $this->compileWheres();
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . $where;

        return $this->conn->prepare($sql)->execute($bindings + $whereBindings);
    }

    public function delete(): bool
    {
        $this->ensureTableSet();
        [$where, $bindings] = $this->compileWheres();

        return $this->conn->prepare("DELETE FROM {$this->table}{$where}")->execute($bindings);
    }

    private function runSelect(?int $limit): PDOStatement
    {
        $this->ensureTableSet();
        [$where, $bindings] = $this->compileWheres();
        $sql = "SELECT {$this->columns} FROM {$this->table}{$where}";

        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($bindings);
        return $stmt;
    }

    /** @return array{string, array<string, mixed>} WHERE clause and its bindings */
    private function compileWheres(): array
    {
        $conditions = [];
        $bindings = [];

        // Numbered placeholders allow the same column to appear twice
        foreach ($this->wheres as $i => [$column, $operator, $value]) {
            $conditions[] = "{$column} {$operator} :where_{$i}";
            $bindings["where_{$i}"] = $value;
        }

        $clause = $conditions ? " WHERE " . implode(' AND ', $conditions) : '';

        return [$clause, $bindings];
    }

    private function reset(): void
    {
        $this->columns = '*';
        $this->limit = null;
        $this->wheres = [];
    }

    private function ensureTableSet(): void
    {
        if (!isset($this->table)) {
            throw new \RuntimeException("Table not set. Call table('table_name') first.");
        }
    }
}
