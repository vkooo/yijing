<?php

namespace Tests\Unit;

use RuntimeException;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Nwidart\Modules\Facades\Module;
use Tests\TestCase;

class ModuleHelperTest extends TestCase
{
    public function testModuleConfigUsesTheRegisteredPathForLowercaseNames(): void
    {
        $routerPath = tempnam(sys_get_temp_dir(), 'vk-module-router-');
        file_put_contents($routerPath, '<?php return ' . var_export([
            'title' => '注册路径测试', 'perms' => 'article', 'children' => [],
        ], true) . ';');
        $module = Mockery::mock(\Nwidart\Modules\Module::class);
        $module->shouldReceive('getExtraPath')->twice()->with('Config/router.php')->andReturn($routerPath);
        Module::shouldReceive('find')->once()->with('article')->andReturn($module);
        Module::shouldReceive('find')->once()->with('ARTICLE')->andReturn($module);
        Cache::put('addons_menu_id', 777);

        try {
            $lowercase = getModuleConfig('article');
            $uppercase = getModuleConfig('ARTICLE');

            $this->assertSame('注册路径测试', $lowercase['router']['title']);
            $this->assertSame(777, $lowercase['router']['pid']);
            $this->assertSame($lowercase, $uppercase);
        } finally {
            unlink($routerPath);
        }
    }

    public function testAllEnabledModuleKeysResolveTheirRouterConfiguration(): void
    {
        Cache::put('addons_menu_id', 777);
        foreach (Module::allEnabled() as $key => $module) {
            $router = getModuleConfig($key)['router'];

            $this->assertNotEmpty($router['title']);
            $this->assertStringStartsWith('addons:', $router['perms']);
        }
    }

    public function testModuleRoutesUseStableIdsAndSupportPermissionNodesWithoutPaths()
    {
        $router = [
            'title' => '文章管理',
            'path' => '/article',
            'perms' => 'article',
            'children' => [
                [
                    'title' => '文章列表',
                    'path' => '/article/index',
                    'perms' => 'article:index',
                    'children' => [
                        [
                            'title' => '添加',
                            'perms' => 'article:create',
                            'type' => 3,
                        ],
                    ],
                ],
            ],
        ];
        $sameRouter = $router;

        setModuleRoutersConfig($router);
        setModuleRoutersConfig($sameRouter);

        $this->assertSame('addons:article', $router['perms']);
        $this->assertSame('/addons/article', $router['path']);
        $this->assertSame('/addons/article/index', $router['redirect']);
        $this->assertSame($router['id'], $sameRouter['id']);
        $this->assertSame($router['children'][0]['id'], $sameRouter['children'][0]['id']);
        $this->assertArrayNotHasKey('path', $router['children'][0]['children'][0]);
        $this->assertSame('addons:article:create', $router['children'][0]['children'][0]['perms']);
        $this->assertSame($router['children'][0]['id'], $router['children'][0]['children'][0]['pid']);
    }

    public function testModuleRouteNormalizationRejectsMissingPermission()
    {
        $this->expectException(RuntimeException::class);
        $router = ['title' => '无权限配置'];
        setModuleRoutersConfig($router);
    }
}
