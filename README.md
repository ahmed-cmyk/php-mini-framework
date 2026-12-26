# php-mini-framework

A small PHP framework built without a framework, to practise vanilla PHP and understand how Laravel works underneath.

## What's in it

- Service container with transient and singleton bindings
- Facades (`Route`, `DB`)
- Router for GET, POST and DELETE with controller actions
- Middleware pipeline
- Request and Response objects (HTML views, JSON, redirects)
- Environment config with `vlucas/phpdotenv`
- PDO query builder and a base model, for MySQL

## Run it

Needs PHP 8, Composer and the `pdo_mysql` extension. MySQL is only needed for database queries.

```bash
composer install
php -S localhost:8000 -t public
```

- `GET /` renders a view
- `GET /api/home` returns JSON

A `.env` file is created from `.env.example` on the first request if you don't have one. Set your database details there.

## Using it

### Routes

Add routes in `routes/web.php` or `routes/api.php`:

```php
Route::get('/api/home', [HomeController::class, 'indexJson']);
```

### Models

Extend `App\Database\Eloquent\Model` and name the table:

```php
class User extends Model
{
    protected static $table = 'users';
}

User::create(['name' => 'Ann']);
User::all();
User::find(1);
User::update(1, ['name' => 'Anne']);
User::delete(1);
```

The table needs an `id` column, plus `created_at` and `updated_at`. To do without the timestamps, set `protected static $timestamps = false;`.

### Query builder

```php
use App\Support\Facades\DB;

DB::table('users')->where('age', '>', 30)->limit(10)->get();
DB::table('users')->where('name', 'Ann')->first();
```

### Middleware

A middleware is a class with a `handle` method. Call `$next($request)` to continue, or return a `Response` to stop there. Register it in the `$middleware` array in `app/Support/Http/Kernel.php`.

```php
public function handle(Request $request, callable $next)
{
    return $next($request);
}
```

## Limitations

A learning project, not meant for production.

- Routes match exact paths only, with no parameters such as `/users/{id}`
- There is no authentication or CSRF protection
- Values in queries are bound, but table names, column names and operators are not escaped, so never take them from user input
- There are no migrations or automated tests
