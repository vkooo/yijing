<?php
namespace Modules\Commission\Services\Admin;


use App\Services\BaseService;
use Modules\Commission\Models\CommissionLevel;

class LevelService extends BaseService
{
    public function __construct(CommissionLevel $model)
    {
        $this->model = $model;
    }

}
