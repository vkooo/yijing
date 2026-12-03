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

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class GlobalException extends Exception
{
    protected $data;
    public function __construct($msg = '', $code = 201, $data = null)
    {
        if(empty($msg)){
            $msg = "操作失败";
        }
        $this->data = $data;
        parent::__construct($msg, $code);
    }
    public function render(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'data' => $this->data,
            'code' => $this->getCode(),
            'msg' => $this->getMessage(),
            "time" => time(),
        ]);
    }
}

