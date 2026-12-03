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

namespace App\Http\Controllers\Admin\Finance;

use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use App\Services\Finance\BankcardService;

class BankcardController extends BaseController
{
    private $messages = [
        'name.unique' => '银行卡名称已存在',
        'name.required' => '银行卡不能为空',
    ];

    public function __construct(BankcardService $userService)
    {
        parent::__construct();

        $this->service = $userService;
    }
    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'name' => 'required|unique:bankcard,name|max:50',
        ];
        VkValidator($rules, $this->messages);

        return parent::create();
    }

    /**
     * @throws GlobalException
     */
    public function update(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'id' => 'required|exists:bankcard,id|numeric',
        ];

        VkValidator($rules, $this->messages);

        return parent::update();
    }
}
