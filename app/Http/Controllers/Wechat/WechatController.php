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

namespace App\Http\Controllers\Wechat;

use App\Exceptions\GlobalException;
use Illuminate\Http\Request;
use \App\Http\Controllers\Controller;
class WechatController extends Controller
{
    public function miniServe(){
        \Log::info("接收微信小程序服务器回执信息======>" .json_encode(request()->all()));
        return app("wechat.mini")->serve();
    }

    public function officialServe(){
        \Log::info("接收微信公众号服务器回执信息======>" .json_encode(request()->all()));

        return app("wechat.official")->serve();
    }
}
