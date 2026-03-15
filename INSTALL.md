# Установка

## Рекомендуемый способ (Laravel Sail)

Проект поддерживает запуск через Laravel Sail (Docker),
что позволяет запустить систему без установки PHP, Composer и PostgreSQL локально.

Требуется:
- Docker
- Docker Compose

### Запуск через Sail

```bash
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed   # опционально
```

Запуск тестов:

```bash
./vendor/bin/sail test
```

---

## Запуск без Docker (локальная установка)

Это руководство описывает локальную установку проекта для разработки.

## Требования

- PHP 8.2+
- Composer 2.x
- Node.js 18+ и npm
- SQLite или PostgreSQL

## Настройка

1) Установите PHP-зависимости:

```bash
composer install
```

2) Установите frontend-зависимости:

```bash
npm install
```

3) Создайте файл окружения:

```bash
cp .env.example .env
```

4) Сгенерируйте ключ приложения:

```bash
php artisan key:generate
```

5) Настройте базу данных в `.env`:

- SQLite (по умолчанию для тестов):
  - `DB_CONNECTION=sqlite`
  - `DB_DATABASE=/absolute/path/to/database.sqlite`
  - Создайте файл: `touch database/database.sqlite`
- PostgreSQL:
  - `DB_CONNECTION=pgsql`
  - `DB_HOST=127.0.0.1`
  - `DB_PORT=5432`
  - `DB_DATABASE=qwerty`
  - `DB_USERNAME=postgres`
  - `DB_PASSWORD=secret`

6) Запустите миграции:

```bash
php artisan migrate
```

7) (Опционально) Засейдите демо-данные:

```bash
php artisan db:seed
```

## Запуск

Запуск backend:

```bash
php artisan serve
```

Запуск frontend dev server (если нужно):

```bash
npm run dev
```

## Тесты

```bash
phpunit
```
