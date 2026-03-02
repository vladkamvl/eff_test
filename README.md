# API списка задач (Laravel)

Простое REST API для управления задачами (To-Do List) на Laravel 12.

## Требования

- PHP 8.2+
- Composer 2+
- Расширение `pdo_sqlite`

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
```

## База данных (SQLite)

Проект настроен на SQLite.

1. Убедитесь, что в `.env` указано:

```env
DB_CONNECTION=sqlite
```

2. Создайте файл базы данных (если его нет):

```bash
touch database/database.sqlite
```

3. Выполните миграции:

```bash
php artisan migrate
```

## Запуск проекта

```bash
php artisan serve
```

Приложение будет доступно по адресу:

- `http://127.0.0.1:8000`

## Swagger / OpenAPI

Генерация документации:

```bash
php artisan l5-swagger:generate
```

Доступ к документации:

- Swagger UI: `http://127.0.0.1:8000/api/documentation`
- OpenAPI JSON: `http://127.0.0.1:8000/docs`

## Эндпоинты задач

- `POST /api/tasks` - создать задачу
- `GET /api/tasks` - получить список задач
- `GET /api/tasks/{id}` - получить задачу по ID
- `PUT /api/tasks/{id}` - обновить задачу
- `DELETE /api/tasks/{id}` - удалить задачу

## Формат задачи

```json
{
  "id": 1,
  "title": "Купить молоко",
  "description": "2 литра, 3.2%",
  "status": "pending",
  "created_at": "2026-03-02T17:00:00.000000Z",
  "updated_at": "2026-03-02T17:00:00.000000Z"
}
```

## Валидация

- `title`: обязательное поле, строка, максимум 255 символов
- `description`: необязательное поле, строка
- `status`: обязательное поле, одно из значений:
  - `pending`
  - `in_progress`
  - `completed`

## Полезные команды

```bash
php artisan route:list
php artisan migrate:status
php artisan test
```