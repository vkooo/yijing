<?php

namespace App\Models\Member;

use App\Models\BaseModel;

class MemberFaceVerifyRecord extends BaseModel
{
    protected $table = 'member_face_verify_record';
    protected $primaryKey = 'id';

    protected $fillable = [
        'member_id',
        'scene',
        'certify_id',
        'status',
        'request_id',
        'result_code',
        'fail_reason',
        'raw_response',
        'ip',
        'user_agent',
        'verified_at',
    ];

    protected $appends = [
        'status_text',
    ];

    protected function getStatusTextAttribute($value)
    {
        $arr = [
            1 => '认证中',
            2 => '通过',
            3 => '失败',
            4 => '取消',
        ];
        return $arr[$this->status] ?? '';
    }

    public function member()
    {
        return $this->hasOne(Member::class, 'id', 'member_id');
    }
}
