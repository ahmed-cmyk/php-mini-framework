# php-mini-framework

A small PHP framework built without a framework, to practise vanilla PHP and understand how Laravel works underneath.

## What's in it

- Service container with transient and singleton bindings
- Facades (`Route`, `DB`)
- Router with controller actions (GET, POST, DELETE)
- Middleware pipeline
- Request and Response objects (HTML views, JSON, redirects)
- Environment config with `vlucas/phpdotenv`
- Early PDO query builder and base model

## Run it

Needs PHP 8 and Composer.

```bash
composer install
php -S localhost:8000 -t public
```

- `GET /` renders a view
- `GET /api/home` returns JSON

## Status

A learning project, still in progress. Routing, views and JSON responses work. Known gaps:

- The database layer is unfinished: model queries do not run yet
- `get()` and `first()` ignore `where` conditions
- `.env` is overwritten from `.env.example` on every request
- The auth and CSRF middleware are placeholders
