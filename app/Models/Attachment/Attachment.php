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

namespace App\Models\Attachment;

use App\Models\BaseModel;
use Overtrue\Pinyin\Converter;
use Overtrue\Pinyin\Pinyin;

class Attachment extends BaseModel
{
    protected $table         = 'attachment';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];
    protected $appends = ["full_url", "edit", "status_text"];

    protected $fillable = [
        'category_id', 'name', 'url', 'thumb', 'storage', 'fileType', 'md5', 'size'
        , "pinyin", "width"
        , "height", "duration",'create_id'
    ];

    public function getFullUrlAttribute($value)
    {
        return get_full_url($this->url, $this->storage);
    }

    public function getThumbAttribute($value)
    {
        if (empty($value)) {
            return $this->full_url;
        }

        return get_full_url($value, $this->storage);
    }

    public function getEditAttribute($value)
    {
        return false;
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($data) {
            if ($data->name){
                $data->pinyin = Pinyin::sentence($data->name, Converter::TONE_STYLE_NONE)->join(' ');
            }
            return $data;
        });
    }

}
