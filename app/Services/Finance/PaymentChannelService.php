<?php

namespace App\Services\Finance;

use App\Models\Finance\PaymentChannel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Crypt;

class PaymentChannelService extends BaseService
{
    public function __construct(PaymentChannel $model)
    {
        $this->model = $model;
    }

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = 'sort')
    {
        return $this->model->newQuery()->select($field)
            ->when(!empty($where['name']), function ($query) use ($where) {
                $query->where('name', 'like', '%' . trim($where['name']) . '%');
            })
            ->when(!empty($where['provider']), function ($query) use ($where) {
                $query->where('provider', $where['provider']);
            })
            ->when(isset($where['status']) && is_numeric($where['status']), function ($query) use ($where) {
                $query->where('status', $where['status']);
            })->orderByDesc('sort')->orderByDesc('id');
    }

    public function create(array $params)
    {
        return parent::create($this->normalize($params));
    }

    public function update(array $params)
    {
        $channel = $this->model->newQuery()->find($params['id'] ?? 0);
        if ($channel) {
            $oldConfig = $channel->getChannelConfig();
            $newConfig = $params['config'] ?? [];
            $secretKeys = ($params['provider'] ?? $channel->provider) === 'alipay'
                ? ['private_key', 'app_secret_cert']
                : ['key', 'mch_secret_key'];
            foreach ($secretKeys as $secretKey) {
                if (empty($newConfig[$secretKey]) && !empty($oldConfig[$secretKey])) {
                    $newConfig[$secretKey] = $oldConfig[$secretKey];
                }
            }
            $params['config'] = $newConfig;
        }
        return parent::update($this->normalize($params));
    }

    public function findForEdit($id): ?array
    {
        $channel = parent::findById($id);
        if (!$channel) return null;
        $data = $channel->toArray();
        $data['config'] = $channel->getChannelConfig();
        return $data;
    }

    public function enabled(): array
    {
        return $this->model->newQuery()->where('status', 1)
            ->orderByDesc('sort')->orderByDesc('id')
            ->get(['id', 'name', 'provider', 'icon', 'description'])->toArray();
    }

    protected function normalize(array $params): array
    {
        $json = json_encode($params['config'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $params['config'] = Crypt::encryptString($json);
        return $params;
    }
}
