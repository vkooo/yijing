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

namespace App\Services\System;

use App\Exceptions\Exception;
use App\Models\Setting\Settings;
use App\Services\BaseService;
use Illuminate\Support\Facades\Artisan;

class SystemSettingService extends BaseService
{
    public function __construct(Settings $config)
    {
        $this->model = $config;
    }

    public function clearCache($type): void
    {
        if ((int) $type === 1) {
            // Laravel 5.8 的 optimize:clear 会清除应用、配置、路由、视图及编译缓存。
            Artisan::call('optimize:clear');
            return;
        }

        Artisan::call('config:clear');
    }
}
