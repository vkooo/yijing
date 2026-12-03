<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

namespace Modules\Kefu\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class KefuServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerSocketChannels();
        $this->registerViews();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $configName = $this->getModuleAlias();

        $this->publishes([
            __DIR__.'/../Config/config.php' => config_path("{$configName}.php"),
        ], 'config');
        $this->mergeConfigFrom(
            __DIR__.'/../Config/config.php', $configName
        );
    }

    /**
     * Register WebSocket channel.
     *
     * @return void
     */
    protected function registerSocketChannels()
    {
        $configName = $this->getModuleAlias();
        $channel = config("{$configName}.socket.channel");
        $handler = config("{$configName}.socket.handler");

        if (!$channel || !$handler) {
            return;
        }
        config([
            "socket.channels.{$channel}" => $handler,
        ]);
    }

    /**
     * Get module config alias from module.json.
     *
     * @return string
     */
    protected function getModuleAlias(): string
    {
        $module = json_decode(file_get_contents(__DIR__ . '/../module.json'), true);

        return strtolower($module['alias'] ?? $module['name'] ?? 'kefu');
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/kefu');

        $sourcePath = __DIR__.'/../Resources/views';

        $this->publishes([
            $sourcePath => $viewPath
        ],'views');

        $this->loadViewsFrom(array_merge(array_map(function ($path) {
            return $path . '/modules/kefu';
        }, Config::get('view.paths')), [$sourcePath]), 'kefu');
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/kefu');

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, 'kefu');
        } else {
            $this->loadTranslationsFrom(__DIR__ .'/../Resources/lang', 'kefu');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
