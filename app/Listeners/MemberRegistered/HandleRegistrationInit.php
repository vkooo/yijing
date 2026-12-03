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

namespace App\Listeners\MemberRegistered;

use App\Events\MemberRegistered;
use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Overtrue\Pinyin\Converter;
use Overtrue\Pinyin\Pinyin;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * 用户注册事件
 */
class HandleRegistrationInit
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param MemberRegistered $event
     * @return false
     * @throws GlobalException
     */
    public function handle(MemberRegistered $event): bool
    {
        $member = $event->member;
        $array = array();

        $array["password"] = $member->password;
        if (!$member->nickname){
            if ($member->mobile){
                $array["nickname"] = substr_replace($member->mobile, '****', 3, 4);
            }else{
                $characters = array_merge(range("A", "Z"), range("a", "z"), range(0, 9));
                shuffle($characters);
                $random_chars = array_slice($characters, 0, 6);
                $array["nickname"] = "VK-" . implode("", $random_chars);
            }
        }else{
            $array["nickname"] = $member->nickname;
        }
        $array["initial"] = strtoupper(substr(Pinyin::abbr($array["nickname"])->join(''), 0, 1));
        $array["pinyin"] = Pinyin::sentence($array["nickname"], Converter::TONE_STYLE_NONE)->join(' ');

        $dir = "member/invitation";
        $qrcode = $dir . "/{$member->id}.png";
        if (!File::exists($qrcode)){
            make_dir($dir);
            $url = vk_config('system_config_basic_appurl') . "?ii=" . $member->code;
            QrCode::format('png')
                ->size(200)
                ->margin(2)
                ->generate($url, public_path($qrcode));
        }

        Member::where("id", $member->id)->update($array);
        return true;
    }


}
