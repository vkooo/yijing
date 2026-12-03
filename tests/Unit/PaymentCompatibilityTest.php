<?php

namespace Tests\Unit;

use App\Plugin\Payment\AliPayStrategy;
use App\Plugin\Payment\WechatPayStrategy;
use GuzzleHttp\Psr7\Response;
use Mockery;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Tests\TestCase;
use Yansongda\Artful\Artful;
use Yansongda\Artful\Contract\HttpClientInterface;
use Yansongda\Pay\Exception\InvalidSignException;
use Yansongda\Pay\Pay;

class PaymentCompatibilityTest extends TestCase
{
    private string $privateKey = '';
    private string $publicKey;
    private string $certificate = '';

    protected function setUp(): void
    {
        parent::setUp();
        Artful::clear();
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        openssl_pkey_export($key, $this->privateKey);
        $this->publicKey = openssl_pkey_get_details($key)['key'];
        $csr = openssl_csr_new(['commonName' => 'payment-upgrade.test'], $key);
        openssl_x509_export(openssl_csr_sign($csr, null, $key, 1, [], 123), $this->certificate);
    }

    protected function tearDown(): void
    {
        Artful::clear();
        parent::tearDown();
    }

    public function testAlipayPublicKeyPaymentsKeepSeparateChannelConfiguration(): void
    {
        $config = ['private_key' => $this->privateKey, 'ali_public_key' => $this->publicKey, 'sign_mode' => 'PUBLIC_KEY'];
        $first = new AliPayStrategy($config + ['app_id' => 'first-app']);
        new AliPayStrategy($config + ['app_id' => 'second-app']);
        $result = $first->pay([
            'order_sn' => 'C123', 'name' => '充值', 'price' => 1.23, 'notify_url' => 'https://example.test/notify/charge/1',
        ], 'web');
        $html = (string) $result->getBody();

        $this->assertStringContainsString("name='app_id' value='first-app'", $html);
        $this->assertStringContainsString('https://example.test/notify/charge/1', $html);
        $this->assertStringNotContainsString('app_cert_sn', $html);
        $this->assertStringContainsString('1.23', $html);
    }

    public function testWechatMiniPaymentSendsV3AmountsAndReturnsSignedInvocationParameters(): void
    {
        $strategy = new WechatPayStrategy($this->wechatConfig());
        $body = json_encode(['prepay_id' => 'test-prepay-id']);
        $http = Mockery::mock(ClientInterface::class);
        $http->shouldReceive('sendRequest')->once()->with(Mockery::on(function (RequestInterface $request) {
            $payload = json_decode((string) $request->getBody(), true);
            $this->assertSame('/v3/pay/transactions/jsapi', $request->getUri()->getPath());
            $this->assertSame(123, $payload['amount']['total']);
            $this->assertSame('mini-app', $payload['appid']);
            $this->assertSame('member-openid', $payload['payer']['openid']);

            return true;
        }))->andReturn(new Response(200, $this->signedHeaders($body), $body));
        Pay::set(HttpClientInterface::class, $http);

        $result = $strategy->pay([
            'order_sn' => 'C123', 'name' => '充值', 'price' => 1.23,
            'openid' => 'member-openid', 'notify_url' => 'https://example.test/notify/charge/1',
        ], 'wx_mini');

        $this->assertSame('prepay_id=test-prepay-id', $result->get('package'));
        $this->assertSame('RSA', $result->get('signType'));
        $this->assertNotEmpty($result->get('paySign'));
    }

    public function testAlipayCertificateModeAndSandboxRemainSupported(): void
    {
        $strategy = new AliPayStrategy([
            'app_id' => 'certificate-app', 'mode' => 'dev', 'sign_mode' => 'CERT',
            'private_key' => $this->privateKey, 'ali_public_key' => $this->certificate,
            'app_cert_public_key' => $this->certificate, 'alipay_root_cert' => $this->certificate,
        ]);
        $html = (string) $strategy->pay(['order_sn' => 'C123', 'name' => '充值', 'price' => 1.23], 'web')->getBody();

        $this->assertStringContainsString('name=\'app_cert_sn\'', $html);
        $this->assertStringContainsString('name=\'alipay_root_cert_sn\'', $html);
        $this->assertStringContainsString('openapi-sandbox.dl.alipaydev.com', $html);
    }

    public function testAlipayCallbackVerifiesTheSignature(): void
    {
        $strategy = new AliPayStrategy([
            'app_id' => 'test-app', 'private_key' => $this->privateKey, 'ali_public_key' => $this->publicKey,
        ]);
        $params = ['app_id' => 'test-app', 'out_trade_no' => 'C123', 'total_amount' => '1.23', 'trade_status' => 'TRADE_SUCCESS'];
        ksort($params);
        $parts = [];
        foreach ($params as $key => $value) {
            $parts[] = $key . '=' . $value;
        }
        openssl_sign(implode('&', $parts), $signature, $this->privateKey, OPENSSL_ALGO_SHA256);
        $params['sign'] = base64_encode($signature);
        $params['sign_type'] = 'RSA2';

        $result = $strategy->callback($params);

        $this->assertSame('C123', $result['out_trade_no']);
        $this->assertSame('TRADE_SUCCESS', $result['trade_status']);
    }

    public function testWechatCallbackVerifiesAndDecryptsWithTheCorrectChannel(): void
    {
        $first = new WechatPayStrategy($this->wechatConfig());
        new WechatPayStrategy(array_replace($this->wechatConfig(), ['mch_secret_key' => str_repeat('b', 32)]));
        $contents = $this->encryptedCallback();

        $result = $first->callback($contents);

        $this->assertSame('C123', $result['resource']['ciphertext']['out_trade_no']);
        $this->assertSame(123, $result['resource']['ciphertext']['amount']['total']);
    }

    public function testWechatCallbackRejectsAnInvalidSignature(): void
    {
        $strategy = new WechatPayStrategy($this->wechatConfig());
        $contents = $this->encryptedCallback();
        $contents['headers']['Wechatpay-Signature'] = base64_encode('invalid');

        $this->expectException(InvalidSignException::class);
        $strategy->callback($contents);
    }

    public function testWechatNotificationReadsTheDecryptedTransaction(): void
    {
        $channel = new \App\Models\Finance\PaymentChannel();
        $channel->setRawAttributes(['id' => 7, 'provider' => 'wxpay', 'config' => json_encode($this->wechatConfig())]);
        $controller = new class($channel) extends \App\Http\Controllers\Notify\NotifyController {
            public function __construct($channel)
            {
                $this->channel = $channel;
            }

            public function verify(): array
            {
                return $this->verifyPayment('wxpay');
            }
        };
        $contents = $this->encryptedCallback();
        $request = \Illuminate\Http\Request::create('/notify/charge/7', 'POST', [], [], [], [], $contents['body']);
        foreach ($contents['headers'] as $name => $value) {
            $request->headers->set($name, $value);
        }
        $this->app->instance('request', $request);

        $result = $controller->verify();

        $this->assertSame('C123', $result['out_trade_no']);
        $this->assertSame('SUCCESS', $result['trade_state']);
    }

    private function wechatConfig(): array
    {
        return [
            'mch_id' => 'test-merchant', 'mch_secret_key' => str_repeat('a', 32),
            'cert_key' => $this->privateKey, 'cert_client' => $this->certificate,
            'mini_app_id' => 'mini-app', 'mp_app_id' => 'official-app', 'app_id' => 'native-app',
            'wechat_public_cert_path' => ['TEST_SERIAL' => $this->publicKey],
        ];
    }

    private function encryptedCallback(): array
    {
        $resource = json_encode([
            'mchid' => 'test-merchant', 'out_trade_no' => 'C123',
            'trade_state' => 'SUCCESS', 'amount' => ['total' => 123],
        ]);
        $nonce = 'test-nonce12';
        $ciphertext = openssl_encrypt($resource, 'aes-256-gcm', str_repeat('a', 32), OPENSSL_RAW_DATA, $nonce, $tag, 'transaction');
        $body = json_encode(['resource' => [
            'algorithm' => 'AEAD_AES_256_GCM', 'associated_data' => 'transaction',
            'nonce' => $nonce, 'ciphertext' => base64_encode($ciphertext . $tag),
        ]]);

        return ['body' => $body, 'headers' => $this->signedHeaders($body)];
    }

    private function signedHeaders(string $body): array
    {
        $timestamp = (string) time();
        $nonce = 'test-response-nonce';
        openssl_sign($timestamp . "\n" . $nonce . "\n" . $body . "\n", $signature, $this->privateKey, OPENSSL_ALGO_SHA256);

        return [
            'Content-Type' => 'application/json', 'Wechatpay-Serial' => 'TEST_SERIAL',
            'Wechatpay-Timestamp' => $timestamp, 'Wechatpay-Nonce' => $nonce,
            'Wechatpay-Signature' => base64_encode($signature),
        ];
    }
}
