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

use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use App\Services\System\SystemSettingService;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WechatController extends BaseController
{
    public function __construct(SystemSettingService $configService)
    {
        parent::__construct();
        $this->service = $configService;
    }

    /**
     * 微信配置修改
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function save(Request $request): \Illuminate\Http\JsonResponse
    {
        modifyEnv($request->input("data"));
        return success();
    }

    /**
     * 微信支付上传密钥
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request): \Illuminate\Http\JsonResponse
    {
        $file = $request->file("file");

        $dir = "wechat/pay/tmp";
        make_dir($dir);
        $result = Storage::disk('local')->putFile($dir, $file);
        return success($result);
    }

    public function savePay(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->input("data");
        $dir = "wechat/pay/cert/";
        make_dir($dir);
        $keyPath =  $dir . "apiclient_key.pem";
        $certPath = $dir . "apiclient_cert.pem";
        if (isset($data["WECHAT_PAYMENT_KEY_PATH"])){
            try {
                $str = Storage::disk('local')->get($data["WECHAT_PAYMENT_KEY_PATH"]);
                file_put_contents($keyPath, $str);
            }catch (FileNotFoundException $exception){
                throw new GlobalException("证书key上传失败");
            }
        }
        if (isset($data["WECHAT_PAYMENT_CERT_PATH"])){
            try {
                $str = Storage::disk('local')->get($data["WECHAT_PAYMENT_CERT_PATH"]);
                file_put_contents($certPath, $str);
            }catch (FileNotFoundException $exception){
                throw new GlobalException("证书cert上传失败");
            }
        }
        $data["WECHAT_PAYMENT_CERT_PATH"] = $certPath;
        $data["WECHAT_PAYMENT_KEY_PATH"] = $keyPath;
        modifyEnv($data);

        return success();
    }

}
