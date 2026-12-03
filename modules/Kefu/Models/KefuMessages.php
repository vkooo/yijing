<?php

namespace Modules\Kefu\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class KefuMessages extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'kefu_messages';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        'member_id', 'kefu_id' ,'session_id' ,'content', "content_type", "sender_type", "is_read"
    ];

    protected $appends = [
        "is_read_text",
        "sender_type_text",
        "content_type_text",
    ];


    protected function getIsReadTextAttribute($value)
    {
        $arr = array(
            0=> "未读",
            1=> "已读",
        );
        return $arr[$this->is_read];
    }

    protected function getSenderTypeTextAttribute($value)
    {
        $arr = array(
            1=> "客服",
            2=> "用户",
        );
        return $arr[$this->sender_type];
    }

    protected function getContentTypeTextAttribute($value)
    {
        $arr = array(
            1=> "文本",
            2=> "图片",
            3=> "图文",
        );
        return $arr[$this->content_type] ?? "未知";
    }

    public function member(){
        return $this->hasOne(\App\Models\Member\Member::class, 'id','member_id');
    }

    public function kefu(){
        return $this->hasOne(Kefu::class, 'id','kefu_id');
    }
}
