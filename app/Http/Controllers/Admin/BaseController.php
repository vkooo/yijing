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

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BaseController extends Controller
{
    protected $service;

    public function __construct()
    {
        $this->initConfig();
    }

    public function initConfig()
    {
        // 请求参数
        $input = request()->input();

        // 分页基础默认值
        defined('LIMIT') or define('LIMIT', isset($input['limit'])? intval($input['limit']): 20);
        defined('PAGE') or define('PAGE', isset($input['page'])? intval($input['page']): 1);

    }

    public function lists(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->lists(request()->input()));
    }

    public function selectList(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->selectList(request()->input()));
    }

    public function findById($id = null): \Illuminate\Http\JsonResponse
    {
        return success($this->service->findById($id));
    }


    public function create(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->create(request()->input()));
    }

    public function update(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->update(request()->input()));
    }

    public function status($id, $status): \Illuminate\Http\JsonResponse
    {
        return success($this->service->status($id, $status));
    }

    public function delete($ids = null): \Illuminate\Http\JsonResponse
    {
        return success($this->service->delete($ids? $ids: request()->input("ids")),'操作成功');
    }

    public function buildForm($id = null): \Illuminate\Http\JsonResponse
    {
        return success($this->service->buildForm($id? $id: request()->input("id")),'操作成功');
    }
}
