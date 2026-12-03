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

namespace App\Models\Member;

use App\Models\BaseModel;

class MemberAddress extends BaseModel
{
    protected $table         = 'member_address';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
        "status_text", "region_code", "region_text"
    ];

    protected $fillable = [
        'member_id', 'realname', 'mobile'
        , "province_code", "city_code", "area_code", "street_code", "address_info"
        , 'status', 'default'
    ];

    public function getRegionCodeAttribute($value)
    {
        if ($this->province_code){
            return [$this->province_code, $this->city_code, $this->area_code, $this->street_code];
        }
        return [];
    }

    public function getRegionTextAttribute($value)
    {
        $arr = [];
        if ($this->province_code)
            $arr[] = get_province($this->province_code);

        if ($this->city_code)
            $arr[] = get_city($this->city_code);

        if ($this->area_code)
            $arr[] = get_area($this->area_code);

        if ($this->street_code)
            $arr[] = get_street($this->street_code);
        return implode(" ", $arr);
    }

}
