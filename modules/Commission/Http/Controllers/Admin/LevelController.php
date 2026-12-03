<?php

namespace Modules\Commission\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use Modules\Commission\Services\Admin\LevelService;

class LevelController extends BaseController
{

    public function __construct(LevelService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

}
