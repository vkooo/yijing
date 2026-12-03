<?php

namespace App\Models\Finance;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class PaymentChannel extends BaseModel
{
    use SoftDeletes;

    protected $table = 'payment_channel';
    protected $fillable = ['name', 'provider', 'icon', 'description', 'config', 'status', 'sort'];
    protected $hidden = ['config', 'deleted_at'];
    protected $appends = ['provider_text', 'status_text'];

    public function getProviderTextAttribute(): string
    {
        return ['alipay' => '支付宝', 'wxpay' => '微信支付'][$this->provider] ?? $this->provider;
    }

    public function getChannelConfig(): array
    {
        $value = $this->attributes['config'] ?? null;
        if (!$value) return [];
        try {
            $value = Crypt::decryptString($value);
        } catch (\Throwable $e) {
            // 兼容迁移前可能存在的明文 JSON。
        }
        $config = json_decode($value, true) ?: [];
        $certificateKeys = $this->provider === 'alipay'
            ? ['private_key', 'ali_public_key', 'app_cert_public_key', 'alipay_root_cert',
                'app_secret_cert', 'app_public_cert_path', 'alipay_public_cert_path', 'alipay_root_cert_path']
            : ['cert_client', 'cert_key', 'mch_secret_cert', 'mch_public_cert_path', 'wechat_public_key_path'];
        foreach ($certificateKeys as $key) {
            $isUploadedPrivateKey = !in_array($key, ['private_key', 'app_secret_cert', 'mch_secret_cert'], true)
                || preg_match('/\.(pem|key)$/i', $config[$key] ?? '');
            if ($isUploadedPrivateKey && !empty($config[$key]) && !$this->isAbsolutePath($config[$key])) {
                $config[$key] = public_path('upload' . DIRECTORY_SEPARATOR . ltrim($config[$key], '/\\'));
            }
        }
        return $config;
    }

    protected function isAbsolutePath(string $path): bool
    {
        return strpos($path, '/') === 0
            || preg_match('/^[A-Za-z]:[\\\\\/]/', $path) === 1
            || preg_match('/^https?:\/\//i', $path) === 1;
    }
}
