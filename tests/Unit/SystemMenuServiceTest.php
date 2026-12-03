<?php

namespace Tests\Unit;

use App\Models\Auth\Menu;
use App\Services\System\Auth\PermissionCacheService;
use App\Services\System\Auth\SystemMenuService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SystemMenuServiceTest extends TestCase
{
    public function testRootNodeLookupCompressesTheResolvedPath()
    {
        $service = new SystemMenuService(new Menu());
        $nodes = [
            1 => ['id' => 1, 'pid' => 0],
            2 => ['id' => 2, 'pid' => 1],
            3 => ['id' => 3, 'pid' => 2],
        ];
        $cache = [];

        $this->assertSame(1, $service->getRootNode(3, $nodes, $cache));
        $this->assertSame([3 => 1, 2 => 1, 1 => 1], $cache);
    }

    public function testRootNodeLookupStopsWhenMenuHierarchyContainsACycle()
    {
        $service = new SystemMenuService(new Menu());
        $nodes = [
            1 => ['id' => 1, 'pid' => 2],
            2 => ['id' => 2, 'pid' => 1],
        ];
        $cache = [];

        $this->assertNull($service->getRootNode(1, $nodes, $cache));
        $this->assertSame([1 => null, 2 => null], $cache);
    }

    public function testInvalidatingPermissionsChangesTheCacheNamespace()
    {
        Cache::flush();
        $before = PermissionCacheService::key(10, 'auths');

        PermissionCacheService::invalidateAll();

        $this->assertNotSame($before, PermissionCacheService::key(10, 'auths'));
    }
}
