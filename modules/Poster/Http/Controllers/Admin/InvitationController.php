<?php

namespace Modules\Poster\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use Modules\Poster\Services\Admin\InvitationService;

class InvitationController extends BaseController
{

    public function __construct(InvitationService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

}
