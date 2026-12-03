<?php

namespace App\Services\System\Auth;

use Illuminate\Support\Facades\Cache;

class PermissionCacheService
{
    const VERSION_KEY = 'permission:version';
    const CACHE_TTL = 86400;

    /**
     * Build a versioned cache key so a permission change invalidates every user
     * without scanning the whole user table.
     */
    public static function key($userId, $type): string
    {
        return sprintf(
            'permission:%s:user:%s:%s',
            self::version(),
            $userId,
            $type
        );
    }

    public static function forgetUser($userId): void
    {
        foreach (['roles', 'auths', 'routers'] as $type) {
            Cache::forget(self::key($userId, $type));

            // Remove legacy keys created before permission caches were versioned.
            Cache::forget("user:{$userId}:{$type}");
        }
    }

    public static function invalidateAll(): void
    {
        Cache::forever(
            self::VERSION_KEY,
            str_replace('.', '-', uniqid('', true))
        );
    }

    private static function version(): string
    {
        $version = Cache::get(self::VERSION_KEY);
        if (!$version) {
            $version = '1';
            Cache::forever(self::VERSION_KEY, $version);
        }

        return (string) $version;
    }
}
