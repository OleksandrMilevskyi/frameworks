# frameworks — Основи роботи з PHP-фреймворками + AI

Практичне завдання: REST CRUD API для однієї сутності, реалізоване двома способами — на **Symfony** та на **Laravel**.

- Варіант (тема): **№47 — Driver**
- Гугл-таблиця з варіантами: https://docs.google.com/spreadsheets/d/16tvH5gfg3np8rNSsKBTni3L9dapb9aOzE_lG5AxuFMs/edit?gid=0#gid=0
- Репозиторій: https://github.com/OleksandrMilevskyi/frameworks
- Приклад-орієнтир: https://github.com/oleksandr-kipz/frameworks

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

## Що вже зроблено

1. Створено структуру папок `frameworks/`, `symfony/`, `laravel/`.
2. Репозиторій підключено до GitHub (`origin` → OleksandrMilevskyi/frameworks).
3. Реалізовано повний код CRUD API для обох фреймворків (entity/model, repository, controller, routes, конфігурація БД через SQLite).
4. Згенеровано дві колекції Postman із прикладами запитів для всіх 5 ендпоінтів кожного API.
5. Додано до гугл-таблиці, обрано варіант — **виконано користувачем**.

## Що залишилось зробити вручну

Через мережеві обмеження середовища, в якому я працюю (немає доступу до Packagist/getcomposer.org — лише до GitHub та репозиторіїв Ubuntu), я не зміг виконати реальний `composer install`/завантаження vendor-залежностей тут. Код обох застосунків написаний повністю і готовий до запуску, але:

1. **Встановити PHP і Composer на своїй машині**, якщо ще не встановлено (https://www.php.net/downloads.php, https://getcomposer.org) — пункти 1–2 завдання.
2. **Виконати `composer install`** в `symfony/` та в `laravel/` окремо — підтягне vendor-залежності.
3. **Надати доступ до репозиторію** користувачу kipz_goo@ztu.edu.ua (Settings → Collaborators на GitHub) — дію з керування доступом я не виконую автоматично з міркувань безпеки.
4. **Запустити обидва сервери** (`symfony serve` і `php artisan serve` на різних портах) та прогнати колекції Postman, щоб переконатись, що все працює саме на вашому середовищі.
5. Закомітити та запушити зміни (нижче я вже зробив коміти локально; push на GitHub вимагає вашого авторизованого облікового запису — деталі в підсумку розмови).
