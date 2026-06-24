# frameworks — Основи роботи з PHP-фреймворками

Практичне завдання: REST CRUD API для однієї сутності, реалізоване двома способами — на **Symfony** та на **Laravel**.

- Варіант (тема): **№47 — Driver**
- Репозиторій: https://github.com/OleksandrMilevskyi/frameworks

## Структура

```
frameworks/
├── symfony/   — Symfony 7 + Doctrine ORM, CRUD для Driver (/api/v1/drivers)
├── laravel/   — Laravel 11 + Eloquent, CRUD для Driver (/api/drivers)
└── postman/   — дві колекції Postman (по одній на кожен фреймворк)
```

Детальний опис ендпоінтів і запуску — у `symfony/README.md` та `laravel/README.md`.

## Сутність Driver (Водій)

Обидві реалізації працюють з однаковим набором полів: `fullName`, `licenseNumber` (унікальний), `licenseCategory`, `phone`, `birthDate`, `hireDate`, `status`. Реалізовано всі 4 операції: **GET** (список + по id), **POST** (створення), **PATCH** (часткове оновлення), **DELETE** (видалення).
