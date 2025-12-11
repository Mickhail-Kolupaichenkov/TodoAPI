
## REAST API PHP
REST API для управления задачами, написанное на чистом PHP.

## Требования
- PHP 7.4 или выше
- MySQL 5.7 или выше
- Apache с mod_rewrite (или другой веб-сервер)

## Установка
1. Клонируйте репозиторий и откройте в редакторе

2. Настройте базу данных:
- Создайте базу данных `todo_db`
- Выполните SQL из файла `db.sql`

3. Настройте подключение к БД в файле `config.php`:
define('DB_HOST', 'localhost');
define('DB_USER', 'ваш_пользователь');
define('DB_PASS', 'ваш_пароль');
// и т.д.

Использование API:

1. Получить все задачи:
    GET /tasks

2. Получить одну задачу
    GET /tasks/{id}

3. Создать задачу
    POST /tasks
Content-Type: application/json
{
    "title": "Новая задача",
    "description": "Описание задачи",
    "status": "pending"
}

4. Обновить задачу
    PUT /tasks/{id}
Content-Type: application/json
{
    "title": "Обновленный заголовок",
    "status": "completed"
}

5. Удалить задачу
    DELETE /tasks/{id}