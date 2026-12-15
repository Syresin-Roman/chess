# ИС «Шахматный турнир» (Laravel 11)

Веб-приложение для проведения шахматных турниров: регистрация игроков, заявки на турниры,
жеребьёвка туров (швейцарская и круговая системы), ввод результатов, турнирная таблица.

Требования: PHP 8.2+, MySQL 5.7+/MariaDB 10.3+ (или SQLite для локальной работы), Composer.

## Роли
| Роль | Возможности |
|---|---|
| Гость | просмотр турниров, таблиц, рейтинга игроков |
| Игрок (user) | + регистрация, смена пароля, подача/отзыв заявки на турнир |
| Администратор (admin) | + CRUD турниров и игроков, состав, жеребьёвка, отмена последнего тура, результаты |

## Локальный запуск
```bash
composer install
cp .env.example .env && php artisan key:generate
# SQLite: touch database/database.sqlite ; в .env DB_CONNECTION=sqlite
php artisan migrate --seed
php artisan serve
```
Тесты: `php artisan test`.

## Развёртывание на бесплатном хостинге (без SSH)
1. Локально выполните `composer install --no-dev --optimize-autoloader` (папка `vendor/` обязательна).
2. Создайте на хостинге MySQL-базу; в phpMyAdmin выполните импорт файла `database/chess_tournament.sql`
   (таблицы + демо-данные + пользователи).
3. Скопируйте `.env.production.example` в `.env`, впишите данные базы и свой адрес сайта (APP_URL).
4. Загрузите ВЕСЬ проект (включая `vendor/` и `.htaccess`) в корень сайта (`htdocs`/`public_html`).
   Корневой `.htaccess` перенаправляет запросы в `public/`.
5. Права на запись для `storage/` и `bootstrap/cache/` (755/775).

## Демо-доступ (из SQL-дампа)
* Администратор: `admin@chess.local` / `Admin12345`
* Игрок: `user@chess.local` / `User12345`
**Смените пароли после первого входа.**
