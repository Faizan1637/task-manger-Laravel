# Task Manager Application

A small Laravel app for creating, reading, updating, and deleting tasks, with an optional receipt image on each task.

Styles are a static file at `public/css/app.css`, so the app does not need a Node build. Uploaded images go to the `public` disk (`storage/app/public/receipts`) and are served from `/storage` after you create the storage link.

## Local setup

Requirements: PHP 8.4 (`curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `zip`), Composer, and MySQL 8.

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Create a database named `task_manager`. The example `.env` expects MySQL at `127.0.0.1:3306` with user `root` and an empty password. Set `DB_PASSWORD` if your server uses one.

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Then open http://127.0.0.1:8000.
