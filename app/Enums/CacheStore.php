<?php

namespace App\Enums;

/**
 * Профили хранилищ кэша, соответствующие {@code config/cache.php}.
 */
enum CacheStore: string
{
    /** Дефолтный store из {@code CACHE_STORE}. */
    case Default = 'default';

    /** Redis-хранилище. */
    case Redis = 'redis';

    /** Файловое хранилище. */
    case File = 'file';

    /** Хранилище в БД. */
    case Database = 'database';
}
