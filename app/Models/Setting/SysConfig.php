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

namespace App\Models\Setting;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class SysConfig extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'sys_config';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $fillable = [
        'category_id', 'name', 'key', "type", "required", 'use_oss', "value", "options", 'desc', 'sort', 'status', 'is_system', 'create_id'
    ];

    protected $appends = [
        "type_text",
        "type_attr",
    ];

    public function getTypeTextAttribute(){
        $type = array_column($this->geTypes(), 'label', "value");
        return $type[$this->type];
    }

    public function getTypeAttrAttribute(){
        $type = array_column($this->geTypes(), 'attr', "value");
        return $type[$this->type];
    }

    public function geTypes(){
        return array(
            array("label"=> "文本框", "value"=> 1, "attr"=> "input"),
            array("label"=> "数字框", "value"=> 2, "attr"=> "number"),
            array("label"=> "多行文本框", "value"=> 3, "attr"=> "textarea"),
            array("label"=> "单选框", "value"=> 4, "attr"=> "radio"),
            array("label"=> "多选框", "value"=> 5, "attr"=> "checkbox"),
            array("label"=> "图片上传", "value"=> 6, "attr"=> "image"),
            array("label"=> "多图片上传", "value"=> 7, "attr"=> "upload_images"),
            array("label"=> "文件上传", "value"=> 8, "attr"=> "file"),
            array("label"=> "富文本编辑器", "value"=> 9, "attr"=> "editor"),
            array("label"=> "密码", "value"=> 10, "attr"=> "password"),
            array("label"=> "分组", "value"=> 11, "attr"=> "group"),
            array("label"=> "下拉框", "value"=> 12, "attr"=> "select"),
            array("label"=> "地图选址", "value"=> 13, "attr"=> "location"),
        );
    }
}
