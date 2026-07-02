# Todo List REST API

Backend REST API untuk aplikasi Todo List menggunakan Laravel dan JWT Authentication.

## Teknologi

- Laravel 12
- JWT Authentication
- MySQL
- REST API

## Fitur

- Login
- Register
- Logout
- Profile User
- CRUD Project
- CRUD Task

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan serve
```

Server berjalan di:

```
http://127.0.0.1:8000
```

## Author

Akmal