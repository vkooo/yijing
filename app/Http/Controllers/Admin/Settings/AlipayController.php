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

class AlipayController extends BaseController
{
    public function __construct(SystemSettingService $configService)
    {
        parent::__construct();
        $this->service = $configService;
    }

    /**
     * 支付宝配置修改
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function save(Request $request): \Illuminate\Http\JsonResponse
    {
        modifyEnv($request->input("data"));
        return success();
    }

    public function savePay(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->input("data");
        $dir = "alipay/pay/cert/";
        make_dir($dir);
        if (isset($data["ALIPAY_PUBLIC_CERT_PATH"])){
            try {
                $publicKeyPath =  $dir . "ali_public_key.crt";
                $str = Storage::disk('local')->get($data["ALIPAY_PUBLIC_CERT_PATH"]);
                file_put_contents($publicKeyPath, $str);
                $data["ALIPAY_PUBLIC_CERT_PATH"] = $publicKeyPath;
            }catch (FileNotFoundException $exception){
                throw new GlobalException("支付宝公钥证书key上传失败");
            }
        }
        if (isset($data["ALIPAY_APP_PUBLIC_CERT_PATH"])){
            try {
                $appPublicKeyPath =  $dir . "ali_app_public_key.crt";
                $str = Storage::disk('local')->get($data["ALIPAY_APP_PUBLIC_CERT_PATH"]);
                file_put_contents($appPublicKeyPath, $str);
                $data["ALIPAY_APP_PUBLIC_CERT_PATH"] = $appPublicKeyPath;
            }catch (FileNotFoundException $exception){
                throw new GlobalException("应用公钥证书key上传失败");
            }
        }
        if (isset($data["ALIPAY_ROOT_CERT_PATH"])){
            try {
                $rootKeyPath =  $dir . "ali_root_key.crt";
                $str = Storage::disk('local')->get($data["ALIPAY_ROOT_CERT_PATH"]);
                file_put_contents($rootKeyPath, $str);
                $data["ALIPAY_ROOT_CERT_PATH"] = $rootKeyPath;
            }catch (FileNotFoundException $exception){
                throw new GlobalException("根目录证书key上传失败");
            }
        }
        modifyEnv($data);

        return success();
    }

}
