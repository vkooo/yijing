<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Admin\BaseController;
use App\Services\Finance\PaymentChannelService;

class PaymentChannelController extends BaseController
{
    public function __construct(PaymentChannelService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function create(): \Illuminate\Http\JsonResponse
    {
        $this->validateInput(false);
        return parent::create();
    }

    public function update(): \Illuminate\Http\JsonResponse
    {
        $this->validateInput(true);
        return parent::update();
    }

    public function findById($id = null): \Illuminate\Http\JsonResponse
    {
        return success($this->service->findForEdit($id));
    }

    private function validateInput(bool $isEdit): void
    {
        $rules = [
            'name' => 'required',
            'provider' => 'required|in:alipay,wxpay',
            'config' => 'required|array',
        ];
        if (request('provider') === 'alipay') {
            $rules['config.app_id'] = 'required';
            if (!$isEdit) {
                $rules['config.private_key'] = 'required';
            }
        } else {
            $rules['config.mch_id'] = 'required';
            if (!$isEdit) {
                $rules['config.key'] = 'required';
            }
        }
        VkValidator($rules, ['name.required' => '通道名称不能为空', 'provider.required' => '请选择支付类型']);
    }
}
