# Laravel — Driver CRUD API (варіант №47)

REST API на Laravel 11 + Eloquent для сутності **Driver** (Водій).

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

За замовчуванням використовується SQLite (`database/database.sqlite`), щоб проєкт працював без окремого сервера БД.

## Модель Driver

| Поле              | Тип                | Опис                                  |
|--------------------|--------------------|----------------------------------------|
| id                 | int                | первинний ключ (автоінкремент)        |
| full_name          | string             | ПІБ водія                              |
| license_number     | string (унікальне) | номер посвідчення водія                |
| license_category   | string             | категорія посвідчення (B, C, D, ...)   |
| phone              | string             | контактний телефон                     |
| birth_date         | date               | дата народження                        |
| hire_date          | date               | дата прийняття на роботу               |
| status             | string             | active / on_leave / fired (default active) |

## Endpoints (`/api`)

| Метод  | URL                | Опис                                  |
|--------|---------------------|----------------------------------------|
| GET    | `/drivers`          | список водіїв (фільтри: status, licenseCategory, fullName) |
| GET    | `/drivers/{id}`      | один водій за id                       |
| POST   | `/drivers`           | створити водія                          |
| PATCH  | `/drivers/{id}`      | часткове оновлення водія                |
| DELETE | `/drivers/{id}`      | видалити водія                          |

Тіла запитів POST/PATCH ідентичні Symfony-версії (camelCase-ключі: `fullName`, `licenseNumber`, `licenseCategory`, `phone`, `birthDate`, `hireDate`, `status`) — контролер сам мапить їх на поля БД у snake_case.

Колекція запитів Postman: `../postman/Laravel_Driver_API.postman_collection.json`.
