# To-Do API (Laravel 10 + Sanctum)

Простое REST API для управления задачами с аутентификацией по токенам.
## Требования
- PHP 8.2+
- Composer
- MySQL или SQLite
- Laravel Sanctum

## Установка
composer install

cp .env.example .env

php artisan key:generate

# база (MySQL):
# прописать в .env DB_* и затем:
php artisan migrate

php artisan serve
