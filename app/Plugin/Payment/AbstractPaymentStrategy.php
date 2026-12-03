<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

namespace App\Plugin\Payment;

use App\Exceptions\GlobalException;
use Yansongda\Artful\Contract\ConfigInterface;
use Yansongda\Pay\Pay;

abstract class AbstractPaymentStrategy implements PaymentStrategy
{
    protected $app;
    protected string $configKey;

    protected function configure(string $provider, array $config): void
    {
        $config['mode'] = match ($config['mode'] ?? '') {
            'dev', 'sandbox' => Pay::MODE_SANDBOX,
            'service' => Pay::MODE_SERVICE,
            '', 'normal' => Pay::MODE_NORMAL,
            default => (int) $config['mode'],
        };
        $this->configKey = 'channel_' . hash('sha256', json_encode($config, JSON_THROW_ON_ERROR));
        Pay::config([
            'http' => $config['http'] ?? config('pay.http', []),
            'logger' => ['enable' => false],
        ]);
        Pay::get(ConfigInterface::class)->set("{$provider}.{$this->configKey}", $config);
    }

    public function callback(array $contents): array
    {
        return $this->app->callback($contents, ['_config' => $this->configKey])->all();
    }

    /**
     * 构造函数，自动初始化支付应用
     */
    public function __construct(array $config = null)
    {
        $config = $config ?? $this->getConfig();
        $this->initApp($config);
    }

    /**
     * 获取支付配置
     * @return array
     */
    protected function getConfig(): array
    {
        // 子类可以自己决定取哪种配置，比如支付宝、微信
        $provider = static::class === AliPayStrategy::class ? 'alipay' : 'wechat';
        return config("pay.{$provider}");
    }

    /**
     * 初始化支付应用实例
     * @param array $config
     */
    abstract protected function initApp(array $config);

    /**
     * 获取支付调用的方法
     * @param string $env
     * @return string
     */
    abstract protected function getPaymentMethod(string $env): string;

    /**
     * 准备支付请求参数
     * @param array $orderData
     * @param string $method
     * @return array
     */
    abstract protected function prepareParams(array $orderData, string $method): array;

    /**
     * 执行支付
     * @param array $orderData
     * @param string $env
     * @return mixed
     * @throws GlobalException
     */
    public function pay(array $orderData, string $env)
    {
        try {
            $method = $this->getPaymentMethod($env);
            $params = $this->prepareParams($orderData, $method);
            $params['_config'] = $this->configKey;
            return $this->app->{$method}($params);
        } catch (\Throwable $e) {
            throw new GlobalException('支付异常: ' . $e->getMessage());
        }
    }
}
