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

namespace App\Http\Controllers\Notify;

use App\Exceptions\GlobalException;
use App\Http\Controllers\Controller;
use App\Plugin\Payment\PaymentFactory;
use App\Models\Finance\PaymentChannel;
use Illuminate\Support\Facades\Log;
use Psr\Http\Message\ResponseInterface;
use Symfony\Bridge\PsrHttpMessage\Factory\HttpFoundationFactory;

class NotifyController extends Controller
{
    protected $app = null;
    protected $channel = null;
    /**
     * 支付渠道与处理方法的映射
     */
    protected $paymentHandlers = [
        'wxpay'  => 'handleWechatPayment',
        'alipay' => 'handleAlipayPayment',
    ];

    /**
     * 统一支付回调入口
     *
     * @param string $provider 支付渠道(wxpay/alipay)
     * @throws GlobalException
     */
    public function notify(string $channelId)
    {
        $provider = null;
        try {
            $this->channel = PaymentChannel::query()->find($channelId);
            if (!$this->channel) {
                throw new GlobalException('支付通道不存在');
            }
            $provider = $this->channel->provider;
            $this->logRequest("收到{$provider}支付回调");

            if (!array_key_exists($provider, $this->paymentHandlers)) {
                throw new GlobalException("不支持的支付渠道: {$provider}");
            }

            $method = $this->paymentHandlers[$provider];
            $result = $this->$method();

            return $result instanceof ResponseInterface
                ? (new HttpFoundationFactory())->createResponse($result)
                : response($result);
        } catch (\Throwable $e) {
            Log::error("支付回调处理失败: " . $e->getMessage(), [
                'provider' => $provider,
                'trace' => $e->getTraceAsString()
            ]);
            return response('fail', 500);
        }
    }

    /**
     * 处理微信支付回调
     */
    protected function handleWechatPayment()
    {
        return $this->verifyPayment('wxpay');

    }

    /**
     * 处理支付宝回调
     */
    protected function handleAlipayPayment()
    {
        return $this->verifyPayment('alipay');
    }


    protected function verifyPayment($provider)
    {
        $input = $this->getRawInput();
        Log::debug("{$provider}原始通知数据", ['input' => $input]);

        $config = $this->channel->getChannelConfig();
        $strategy = PaymentFactory::create($provider, $config);
        $this->app = $strategy->getApp();
        $request = request();
        $contents = $provider === 'wxpay'
            ? ['body' => $request->getContent(), 'headers' => $request->headers->all()]
            : $request->all();
        $verifier = $strategy->callback($contents);
        if ($provider === 'wxpay') {
            $verifier = $verifier['resource']['ciphertext'] ?? [];
            if (($verifier['trade_state'] ?? '') !== 'SUCCESS') {
                throw new GlobalException('微信支付尚未成功');
            }
            if (($verifier['mchid'] ?? $verifier['sp_mchid'] ?? '') !== ($config['mch_id'] ?? '')
                || (!empty($config['sub_mch_id']) && ($verifier['sub_mchid'] ?? '') !== $config['sub_mch_id'])) {
                throw new GlobalException('微信支付商户与支付通道不匹配');
            }
        } elseif (!in_array($verifier['trade_status'] ?? '', ['TRADE_SUCCESS', 'TRADE_FINISHED'], true)) {
            throw new GlobalException('支付宝支付尚未成功');
        } elseif (($verifier['app_id'] ?? '') !== ($config['app_id'] ?? '')) {
            throw new GlobalException('支付宝应用与支付通道不匹配');
        }
        Log::info("{$provider}验证结果", ['result' => $verifier]);

        return $verifier;
    }
    /**
     * 获取原始输入数据
     */
    protected function getRawInput()
    {
        return request()->getContent();
    }

    /**
     * 记录请求日志
     */
    protected function logRequest($message)
    {
        Log::info($message, [
            'input' => $this->getRawInput(),
            'headers' => request()->headers->all(),
            'ip' => request()->ip()
        ]);
    }
}
