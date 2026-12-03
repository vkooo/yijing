<?php

namespace App\Services\Wechat;

use App\Exceptions\Exception;
use App\Models\Wechat\ReplyKeyword;
use App\Services\BaseService;
use Illuminate\Support\Facades\Log;

class ReplyKeywordService extends BaseService
{
    public function __construct(ReplyKeyword $replyKeyword)
    {

        $this->model = $replyKeyword;
    }

    public function findByKeyword($keyword)
    {
        return $this->model->newQuery()->where("keyword", $keyword)->where("status", 1)->first();
    }
}
