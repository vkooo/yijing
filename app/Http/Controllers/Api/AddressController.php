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

namespace App\Http\Controllers\Api;

use App\Rules\PhoneNumberRule;
use App\Services\Member\MemberAddressService;
use Illuminate\Http\Request;

class AddressController extends ApiController
{
    private $messages = [
        "id.required" => 'ID不能为空',
        "id.exists" => 'ID不存在',
        'realname.required' => '姓名不能为空',
        'province_code.required' => '省份不能为空',
        'city_code.required' => '城市不能为空',
        'area_code.required' => '区(县)不能为空',
        'address_info.required' => '详细地址不能为空',
    ];

    public function __construct(MemberAddressService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function lists(Request $request)
    {
        return success($this->service->selectList(array(
            "member_id" => request("member")->id,
        )));
    }

    public function create(Request $request)
    {
        $rules = array(
            'realname' => 'required',
            'mobile' => new PhoneNumberRule,
            "province_code"=> "required",
            "city_code"=> "required",
            "area_code"=> "required",
            "address_info"=> "required",
        );
        VkValidator($rules, $this->messages);

        $input = $request->only([
            "realname", "mobile"
            , "province_code", "city_code", "area_code", "address_info"
        ]);
        $this->service->create($input);
        return success();
    }

    public function findById($id)
    {
        return success($this->service->findById($id));
    }

    public function update(Request $request)
    {
        $rules = array(
            'id' => 'required|exists:member_address',
            'realname' => 'required',
            'mobile' => new PhoneNumberRule,
            "province_code"=> "required",
            "city_code"=> "required",
            "area_code"=> "required",
            "address_info"=> "required",
        );
        VkValidator($rules, $this->messages);

        $input = $request->only([
            "id", "realname", "mobile"
            , "province_code", "city_code",
            "area_code",
            "street_code",
            "address_info"
        ]);
        $this->service->update($input);
        return success();
    }

    public function setDefault($id)
    {
        $this->service->setDefault($id);
        return success();
    }

    public function delete($id)
    {
        $this->service->delete($id);
        return success();
    }
}
