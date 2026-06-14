# Laravel Starter (Docker)

Базовый шаблон Laravel с Docker: авторизация, регистрация, пустая главная страница и панель управления. В комплекте переиспользуемые UI-утилиты (кастомный select, клиентская валидация форм, toast, modal и др.).

## Быстрый старт

1. Скопируйте `.env.example` в `.env` и при необходимости измените переменные окружения:

```bash
cp .env.example .env
```

В `.env` задайте `UID` и `GID` (в Linux: `id -u` и `id -g`). В Windows при bind-mount томах `chown` может выдавать «Operation not permitted» — это нормально, если файлы доступны для записи.

2. Запустите сервисы:

```bash
docker compose -f compose.dev.yaml up -d
```

3. Сгенерируйте ключ приложения:

```bash
docker compose -f compose.dev.yaml exec workspace php artisan key:generate
```

4. Установите зависимости, выполните миграции и соберите фронтенд:

```bash
docker compose -f compose.dev.yaml exec workspace composer install
docker compose -f compose.dev.yaml exec workspace npm install
docker compose -f compose.dev.yaml exec workspace php artisan migrate
docker compose -f compose.dev.yaml exec workspace php artisan db:seed
docker compose -f compose.dev.yaml exec workspace npm run dev
```

После обновления фронтенда пересоберите ассеты: `npm run build` (в `workspace` или локально).

Composer и Node.js доступны только в сервисе **`workspace`**. В контейнере **`php-fpm`** нет `composer` — используйте `workspace`.

Альтернатива: войти в оболочку workspace и выполнить команды там:

```bash
docker compose -f compose.dev.yaml exec workspace bash
```

5. Откройте [http://localhost](http://localhost).

### Windows и том `vendor`

Каталог `vendor` хранится в именованном томе Docker (`vendor-data`), чтобы `composer install` выполнялся в case-sensitive файловой системе Linux. Для чистой установки: `docker compose -f compose.dev.yaml down -v` (удаляются все тома, включая данные PostgreSQL) или удалите только том vendor в Docker Desktop.

Если в образе `workspace` нет `composer`, пересоберите его:

```bash
docker compose -f compose.dev.yaml build --no-cache workspace
docker compose -f compose.dev.yaml up -d
```

## Маршруты

| URL | Описание |
|---|---|
| `/` | Главная (пустая) |
| `/login` | Вход |
| `/register` | Регистрация |
| `/dashboard` | Панель (требует авторизации) |

После `db:seed` создаётся администратор: `admin@example.com` / `password`.

## Переменные окружения

| Переменная | Назначение |
|---|---|
| `CACHE_STORE` | Драйвер кэша: `redis` (Docker) или `file` (без Redis) |
| `APP_SITE_MAINTENANCE` | `true` — показ страницы обслуживания (админ проходит) |

## Использование Docker

### Доступ к workspace

```bash
docker compose -f compose.dev.yaml exec workspace bash
```

### Artisan

```bash
docker compose -f compose.dev.yaml exec workspace php artisan migrate
docker compose -f compose.dev.yaml exec workspace php artisan db:seed
docker compose -f compose.dev.yaml exec workspace php artisan cache:clear
```

### Пересборка, остановка, логи

```bash
docker compose -f compose.dev.yaml up -d --build
docker compose -f compose.dev.yaml down
docker compose -f compose.dev.yaml logs -f
docker compose -f compose.dev.yaml logs -f web
```

## Кэш

Кэш построен поверх Laravel Cache с отказоустойчивостью: при недоступности хранилища данные берутся из callback без падения запроса.

Классы в `App\Cache\`:

- **`CacheTrait`** — основной способ кэширования в сервисах и моделях
- **`ResilientCache`** — низкоуровневые `get()` / `clear()` с fallback
- **`CacheStoreFactory`** — выбор store по профилю (`App\Enums\CacheStore`)

Пример в сервисе:

```php
use App\Cache\CacheTrait;

final class ExampleService
{
    use CacheTrait;

    public function getItem(int $id): array
    {
        return $this->getFromCache(
            sprintf('items:%d', $id),
            fn () => ['id' => $id, 'name' => 'Example'],
        );
    }
}
```

Третий аргумент `getFromCache()` — TTL в секундах (по умолчанию 3600). После изменения данных вызывайте `clearCache($key)`.

## Предупреждение Git «safe.directory»

```bash
git config --global --add safe.directory "/absolute/path/to/this/project"
```

Укажите абсолютный путь к проекту (например, `e:/work/freelance/lara-clear` в Windows).

## Продакшен

Продакшен-конфигурация: `compose.prod.yaml`. Образ можно развернуть на VPS, AWS ECS, Kubernetes и т.д.

- PHP **8.4** FPM
- Node.js **22.x** (сборка ассетов через Vite)
- PostgreSQL **16**
- Redis (кэш и сессии)
- Nginx
