<?php

namespace App\Models\Member;

use App\Models\BaseModel;

class MemberTag extends BaseModel
{
    protected $table = 'member_tags';

    protected $primaryKey = 'id';

    protected $fillable = [
        'member_id', 'name', 'kefu_id',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id');
    }
}
