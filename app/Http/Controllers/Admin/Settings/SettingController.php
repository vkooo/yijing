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

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Admin\BaseController;
use App\Services\System\SystemSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends BaseController
{
    public function __construct(SystemSettingService $configService)
    {
        parent::__construct();
        $this->service = $configService;
    }

    /**
     * 系统基本配置
     * @param $name
     * @param null $key
     * @return JsonResponse
     */
    public function get($name, $key = null): JsonResponse
    {

        $key = $key? '.'.$key: '';
        $config = config("{$name}{$key}");
        return success(empty($config) ? null : $config);
    }

    /**
     * 系统基本配置
     * @param Request $request
     * @return JsonResponse
     */
    public function save(Request $request): JsonResponse
    {
        // 1. 强效安全拦截：限制参数类型，防止路径穿越和恶意注入
        $input = $request->validate([
            'name' => 'required|string|alpha_dash', // 强制只允许字母、数字、破折号、下划线
            'key'  => 'nullable|string|alpha_dash',
            'data' => 'required|array',             // 强制 data 必须是数组
        ]);

        $name = $input['name'];
        $key  = $input['key'] ?? '';
        $data = $input['data'];

        // 2. 修改 Config 配置文件 (修改后会自动清缓存)
        modifyConfig($name, $data, $key);

        // 系统基础配置已迁移到 sys_config；这里继续服务其他旧配置文件。
        return success();
    }

    public function clearCache(Request $request): JsonResponse
    {
        $input = $request->validate([
            'type' => 'required|integer|in:1,2',
        ]);

        $this->service->clearCache($input['type']);

        $message = (int) $input['type'] === 1 ? '全部缓存清除成功' : '配置缓存清除成功';
        return success(null, $message);
    }

    public function getPage(){

    }
}
