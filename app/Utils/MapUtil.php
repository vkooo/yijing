<?php

namespace App\Utils;

class MapUtil
{
    public const PROVIDER_TENCENT = 'tencent';
    public const PROVIDER_AMAP = 'amap';

    public static function provider(): string
    {
        $provider = strtolower(trim((string) vk_config('system_config_map_provider')));

        return in_array($provider, [self::PROVIDER_TENCENT, self::PROVIDER_AMAP], true)
            ? $provider
            : self::PROVIDER_TENCENT;
    }

    public static function key(): string
    {
        return self::provider() === self::PROVIDER_AMAP
            ? self::amapKey()
            : self::tencentKey();
    }

    public static function tencentKey(): string
    {
        return trim((string) vk_config('system_config_map_tencent_key'));
    }

    public static function amapKey(): string
    {
        return trim((string) vk_config('system_config_map_amap_key'));
    }

    public static function referer(): string
    {
        return trim((string) vk_config('system_config_map_referer')) ?: 'vk_referer';
    }

    public static function securityCode(): string
    {
        return trim((string) vk_config('system_config_map_security_code'));
    }

    public static function pickerProps(): array
    {
        return [
            'mapProvider' => self::provider(),
            'mapKey' => self::key(),
            'mapReferer' => self::referer(),
            'mapSecurityCode' => self::securityCode(),
        ];
    }
}
