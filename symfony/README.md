# Symfony — Driver CRUD API (варіант №47)

REST API на Symfony 7 + Doctrine ORM для сутності **Driver** (Водій).

## Запуск

```bash
composer install
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
symfony serve
# або: php -S 127.0.0.1:8000 -t public
```

За замовчуванням використовується SQLite (`var/data.db`), щоб проєкт працював без окремого сервера БД.

## Сутність Driver

| Поле             | Тип                | Опис                                  |
|-------------------|--------------------|----------------------------------------|
| id                | int                | первинний ключ (автоінкремент)        |
| fullName          | string             | ПІБ водія                              |
| licenseNumber     | string (унікальне) | номер посвідчення водія                |
| licenseCategory   | string             | категорія посвідчення (B, C, D, ...)   |
| phone             | string             | контактний телефон                     |
| birthDate         | date               | дата народження                        |
| hireDate          | date               | дата прийняття на роботу               |
| status            | string             | active / on_leave / fired (default active) |

## Endpoints (`/api/v1`)

| Метод  | URL                | Опис                                  |
|--------|---------------------|----------------------------------------|
| GET    | `/drivers`          | список водіїв (фільтри: status, licenseCategory, fullName) |
| GET    | `/drivers/{id}`      | один водій за id                       |
| POST   | `/drivers`           | створити водія                          |
| PATCH  | `/drivers/{id}`      | часткове оновлення водія                |
| DELETE | `/drivers/{id}`      | видалити водія                          |

Приклад тіла запиту POST:

```json
{
  "fullName": "Іваненко Іван Іванович",
  "licenseNumber": "AA123456",
  "licenseCategory": "B",
  "phone": "+380501234567",
  "birthDate": "1990-05-12",
  "hireDate": "2022-01-10",
  "status": "active"
}
```

Колекція запитів Postman: `../postman/Symfony_Driver_API.postman_collection.json`.
