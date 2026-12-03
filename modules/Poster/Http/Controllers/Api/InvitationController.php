<?php
namespace Modules\Poster\Http\Controllers\Api;



use App\Http\Controllers\Api\ApiController;
use Modules\Poster\Services\Api\InvitationService;

class InvitationController extends ApiController
{
    public function __construct(InvitationService $service)
    {
        $this->service = $service;
        parent::__construct();
    }

    public function lists(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->lists(request()->input()));
    }

    public function findById($id = null): \Illuminate\Http\JsonResponse
    {
        return success($this->service->findById($id));
    }

    public function generate($id = null): \Illuminate\Http\JsonResponse
    {
        return success($this->service->generate($id));
    }

}
