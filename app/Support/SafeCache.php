<?php

namespace App\Support;

use Closure;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Cache access that degrades to a fallback store when the primary store
 * (for example Redis) is unavailable. Loader exceptions are never swallowed.
 * A null result is treated as a miss and is loaded again on the next call.
 */
class SafeCache
{
    public static function remember(string $key, int $ttlSeconds, Closure $callback): mixed
    {
        try {
            $cached = self::primary()->get($key);
        } catch (Throwable) {
            try {
                $cached = self::fallback()->get($key);
            } catch (Throwable) {
                $cached = null;
            }
        }

        if ($cached !== null) {
            return $cached;
        }

        // The loader runs outside every try/catch so its exceptions propagate
        // immediately and it is never executed twice for one call.
        $value = $callback();

        try {
            self::primary()->put($key, $value, $ttlSeconds);
        } catch (Throwable) {
            try {
                self::fallback()->put($key, $value, $ttlSeconds);
            } catch (Throwable) {
                // Neither store accepted the value; the caller still gets it.
            }
        }

        return $value;
    }

    /**
     * Clears both stores so a value written during an outage cannot be served
     * once the primary store recovers or fails again.
     */
    public static function forget(string $key): void
    {
        try {
            self::primary()->forget($key);
        } catch (Throwable) {
            // Best effort: the fallback copy is still cleared below.
        }

        try {
            self::fallback()->forget($key);
        } catch (Throwable) {
            // Best effort: nothing else to clear.
        }
    }

    private static function primary(): Repository
    {
        return Cache::store();
    }

    private static function fallback(): Repository
    {
        return Cache::store(config('cache.fallback_store', 'file'));
    }
}
