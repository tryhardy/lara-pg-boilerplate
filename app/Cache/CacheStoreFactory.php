<?php

namespace App\Cache;

use App\Enums\CacheStore;

/**
 * Резолвит профиль кэша (enum) в имя store Laravel с учётом config.
 */
final class CacheStoreFactory
{
    /**
     * Возвращает имя store для операции с кэшем.
     *
     * null → дефолтный store из CACHE_STORE.
     * Redis/File/Database → соответствующий store или fallback на дефолтный, если не настроен.
     * Произвольная строка → передаётся как есть (имя store из config/cache.php).
     */
    public static function resolve(CacheStore|string|null $store = null): string
    {
        if ($store === null) {
            return self::default();
        }

        if ($store instanceof CacheStore) {
            return self::resolveEnum($store);
        }

        return self::resolveEnum(CacheStore::tryFrom($store) ?? $store);
    }

    /**
     * Профили кэша, настроенные в config.
     *
     * @return list<CacheStore>
     */
    public static function enabled(): array
    {
        $stores = [];

        foreach (CacheStore::cases() as $store) {
            if (self::isEnabled($store)) {
                $stores[] = $store;
            }
        }

        return $stores;
    }

    /**
     * Проверяет, настроен ли профиль в config.
     */
    public static function isEnabled(CacheStore $store): bool
    {
        return self::isStoreConfigured(self::storeName($store));
    }

    /**
     * Имя дефолтного store из config/cache.php (CACHE_STORE, по умолчанию file).
     */
    public static function default(): string
    {
        return (string) config('cache.default');
    }

    /**
     * Резолвит enum-профиль; при отсутствии конфигурации возвращает дефолтный store.
     */
    private static function resolveEnum(CacheStore|string $store): string
    {
        if (! $store instanceof CacheStore) {
            return $store;
        }

        if ($store === CacheStore::Default) {
            return self::default();
        }

        if (! self::isEnabled($store)) {
            return self::default();
        }

        return $store->value;
    }

    /**
     * Имя store в config для проверки: Default → CACHE_STORE, остальные → значение enum.
     */
    private static function storeName(CacheStore $store): string
    {
        return $store === CacheStore::Default ? self::default() : $store->value;
    }

    /**
     * Проверяет наличие store в config и минимально необходимые параметры драйвера.
     */
    private static function isStoreConfigured(string $store): bool
    {
        $stores = config('cache.stores', []);

        if (! isset($stores[$store]) || ! is_array($stores[$store])) {
            return false;
        }

        $driver = $stores[$store]['driver'] ?? null;

        if (! is_string($driver) || $driver === '' || $driver === 'null') {
            return false;
        }

        if ($driver === 'redis') {
            $config = config('database.redis.'.($stores[$store]['connection'] ?? 'cache'));

            return is_array($config)
                && (filled($config['url'] ?? null) || filled($config['host'] ?? null));
        }

        return match ($driver) {
            'database' => filled($stores[$store]['table'] ?? null),
            'file' => filled($stores[$store]['path'] ?? null),
            default => true,
        };
    }
}
