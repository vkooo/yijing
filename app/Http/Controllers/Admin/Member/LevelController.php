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

namespace App\Http\Controllers\Admin\Member;

use App\Http\Controllers\Admin\BaseController;
use App\Services\Member\MemberLevelService;

class LevelController extends BaseController
{
    private $messages = [
        'name.required' => '菜单名称不能为空',
        'level.required' => '等级不能为空',
        'level.unique' => '等级已存在',
        'level.numeric' => '等级只能为数字',
    ];
    public function __construct(MemberLevelService $memberLevelService)
    {
        parent::__construct();

        $this->service = $memberLevelService;
    }

    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'name' => 'required|max:50',
            'level' => 'required|unique:member_level,level|numeric|min:1|max:10',
        ];

        VkValidator($rules, $this->messages);
        return parent::create();
    }

}
