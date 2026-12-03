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

use App\Models\Common\Area;
use App\Models\Common\City;
use App\Models\Common\Province;
use App\Services\System\SystemCommonService;
use Illuminate\Http\Request;

class WebsiteController extends BaseController
{
    public function __construct(SystemCommonService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function init(){
        $config = config("vksystem.basic");

        $vkConfig = vk_config(
            "system_config_basic_name",
            "system_config_basic_appurl",
            "system_config_basic_forbidden_ip",
            "system_config_basic_beian",
            "system_config_basic_logo",
            "system_config_basic_wap_logo",
            "system_config_basic_close",
            "attachment_config_method",
            "attachment_config_ext"
        );
        $config["name"] = $vkConfig["system_config_basic_name"];
        $config["appurl"] = $vkConfig["system_config_basic_appurl"];
        $config["forbiddenip"] = $vkConfig["system_config_basic_forbidden_ip"];
        $config["beian"] = $vkConfig["system_config_basic_beian"];
        $config["logo"] = $vkConfig["system_config_basic_logo"];
        $config["waplogo"] = $vkConfig["system_config_basic_wap_logo"];
        $config["close"] = $vkConfig["system_config_basic_close"];
        $config["upload_method"] = $vkConfig["attachment_config_method"];
        return success($config);
    }

    public function dashboardInit(){
        return success($this->service->dashboardInit());
    }

    public function memberEchart(Request $request){
        return success($this->service->memberEchart($request->input()));
    }

    public function getProvince()
    {
        return success(Province::get());
    }

    public function getCity()
    {
        return success(City::where(function ($query){
            if (request("province_code")){
                $query->where("province_code", request("province_code"));
            }
        })->get());
    }

    public function getArea()
    {
        return success(Area::where(function ($query){
            if (request("city_code")){
                $query->where("city_code", request("city_code"));
            }
        })->get());
    }
}
