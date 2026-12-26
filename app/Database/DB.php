<?php

namespace App\Database;

use App\Core\Container;

class DB
{
    private Connection $connection;

    public function __construct(Container $app)
    {
        $this->connection = $app->get('db');
    }

    public function table(string $table): QueryBuilder
    {
        // A fresh builder per query, so conditions never leak between queries
        $builder = new QueryBuilder($this->connection->getConnectionObject());

        return $builder->table($table);
    }
}
