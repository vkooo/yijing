<?php

namespace Modules\Commission\Http\Controllers\Admin;

use App\Http\Controllers\Admin\BaseController;
use Modules\Commission\Services\Admin\AgentService;

class AgentController extends BaseController
{

    public function __construct(AgentService $agentService)
    {
        parent::__construct();

        $this->service = $agentService;
    }

    public function Lists(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->lists(request()->input()));
    }

}
