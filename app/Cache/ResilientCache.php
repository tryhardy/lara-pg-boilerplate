<?php

namespace App\Cache;

use App\Enums\CacheStore;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache as CacheFacade;
use PDOException;
use Throwable;

/**
 * Отказоустойчивый кэш: при недоступности хранилища выполняет callback без кэширования.
 */
final class ResilientCache
{
    /**
     * Получение данных из кеша.
     *
     * @param  callable(): mixed  $callback
     */
    public static function get(string $key, int $ttl, callable $callback): mixed
    {
        return self::execute(
            CacheStore::Default,
            fn (string $store) => CacheFacade::store($store)->remember($key, $ttl, $callback),
            $callback,
        );
    }

    /**
     * Удаление данных из дефолтного кеша.
     */
    public static function clear(string $key): void
    {
        self::execute(
            CacheStore::Default,
            fn (string $store) => CacheFacade::store($store)->forget($key),
        );
    }

    /**
     * Резолвит store, выполняет операцию; при недоступности хранилища возвращает fallback.
     *
     * @param  callable(string): mixed  $operation
     * @param  (callable(): mixed)|null  $fallback
     */
    private static function execute(CacheStore $store, callable $operation, ?callable $fallback = null): mixed
    {
        $resolved = CacheStoreFactory::resolve($store);

        try {
            return $operation($resolved);
        } catch (Throwable $e) {
            if (! self::isCacheInfrastructureError($e)) {
                throw $e;
            }

            return $fallback !== null ? $fallback() : null;
        }
    }

    /**
     * Ошибка недоступности хранилища (Redis, database, file, memcached и т.д.).
     */
    private static function isCacheInfrastructureError(Throwable $e): bool
    {
        if (self::isInfrastructureException($e)) {
            return true;
        }

        return self::messageIndicatesInfrastructureFailure(strtolower($e->getMessage()));
    }

    /**
     * Проверяет, относится ли исключение к инфраструктуре кэша (Redis, PDO, сеть).
     */
    private static function isInfrastructureException(Throwable $e): bool
    {
        if ($e instanceof QueryException || $e instanceof PDOException) {
            return self::messageIndicatesInfrastructureFailure(strtolower($e->getMessage()));
        }

        if (class_exists(\RedisException::class, false) && $e instanceof \RedisException) {
            return true;
        }

        if (class_exists(\MemcachedException::class, false) && $e instanceof \MemcachedException) {
            return true;
        }

        $class = $e::class;

        if (str_starts_with($class, 'Illuminate\\Redis\\')) {
            return true;
        }

        if (str_starts_with($class, 'Predis\\') && str_contains($class, 'Connection')) {
            return true;
        }

        return str_contains($class, 'ConnectionException')
            || str_contains($class, 'ConnectionTimeoutException');
    }

    /**
     * Определяет по тексту сообщения, что ошибка связана с недоступностью хранилища.
     */
    private static function messageIndicatesInfrastructureFailure(string $message): bool
    {
        if ($message === '') {
            return false;
        }

        foreach (
            [
                'connection refused',
                'connection timed out',
                'connection reset',
                'could not connect',
                'no connection could be made',
                'server has gone away',
                'lost connection',
                'too many connections',
                'getaddrinfo failed',
                'php_network_getaddresses',
                'name or service not known',
                'network is unreachable',
                'permission denied',
                'read-only file system',
                'sqlstate[hy000] [2002]',
                'sqlstate[08006]',
                'redis',
                'memcached',
            ] as $needle
        ) {
            if (str_contains($message, $needle)) {
                return true;
            }
        }

        return false;
    }
}
