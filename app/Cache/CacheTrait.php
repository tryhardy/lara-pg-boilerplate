<?php

namespace App\Cache;

/**
 * Удобный API кэширования для сервисов и моделей.
 */
trait CacheTrait
{
    /** TTL кэша по умолчанию (секунды). */
    private const CACHE_TTL = 3600;

    /**
     * Читает значение из кэша или вычисляет через callback.
     *
     * @param  callable(): mixed  $callback
     */
    protected function getFromCache(string $key, callable $callback, int $ttl = self::CACHE_TTL): mixed
    {
        return ResilientCache::get($key, $ttl, $callback);
    }

    /**
     * Удаляет значение из кэша по ключу.
     */
    public static function clearCache(string $key): void
    {
        ResilientCache::clear($key);
    }
}
