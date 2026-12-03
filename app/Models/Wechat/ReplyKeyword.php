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

namespace App\Models\Wechat;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReplyKeyword extends BaseModel
{
    use SoftDeletes;
    protected $table         = 'wechat_reply_keyword';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];
    protected $appends = ["status_text", "type_text"];

    protected $fillable = [
        "keyword", "status", 'type', 'data', "create_id", "update_id"
    ];


    public function getTypeTextAttribute($value)
    {
        $arr = array(
            "image"=> "图片",
            "text"=> "文本",
            "voice"=> "音频",
            "video"=> "视频",
            "news"=> "图文",
        );
        return $arr[$this->type];
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            if (is_array($data->data)){
                $data->data = json_encode($data->data);
            }
            return $data;
        });

        static::updating(function ($data) {
            if (is_array($data->data)){
                $data->data = json_encode($data->data);
            }
            return $data;
        });
    }
}
