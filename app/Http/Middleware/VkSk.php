<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）- 安全重构最终版
 * // +----------------------------------------------------------------------
 */

namespace App\Http\Middleware;

use Closure;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VkSk
{
    // 💡 建议后期移至 .env 文件中：env('VK_SK_KEY', 'vk666!*@#?.#@')
    private $key = "vk666!*@#?.#@";
    // 💡 建议后期移至 .env 文件中：env('VK_SK_SECRET', 'MaYoaMQ3zpWJFWtN9mqJqKpHrkdFwLd9DDlFWk2NnVR1mChVRI6THVe6KsCnhpoR')
    private $secret = "MaYoaMQ3zpWJFWtN9mqJqKpHrkdFwLd9DDlFWk2NnVR1mChVRI6THVe6KsCnhpoR";

    public function handle(Request $request, Closure $next)
    {
        $actions = $request->route()->getAction();

        // 不验证sk
        if (isset($actions["vksk"]) && !$actions["vksk"]) {
            return $next($request);
        }

        // 获取前端传来的安全 Header
        $signature = $request->header("VK-SK");
        $timestamp = $request->header("VK-Timestamp");
        $nonce     = $request->header("VK-Nonce");

        // 1. Fail-Fast 尽早拦截（缺少必要参数直接拒绝）
        if (!$signature || !$timestamp || !$nonce) {
            return response()->json([
                'code' => 403,
                'msg'  => 'Missing security headers',
                'data' => null,
                'time' => time(),
            ]);
        }

        // 2. 防重放攻击：校验时间戳 (误差超过 60 秒视为过期请求)
        // 💡 调试模式下放行，方便抓包重发测试
        if (!config('app.debug') && abs(time() - (int)$timestamp) > 60) {
            return response()->json([
                'code' => 403,
                'msg'  => 'Request expired',
                'data' => null,
                'time' => time(),
            ]);
        }

        // 3. 防重放攻击：校验 Nonce (防止 60 秒内同一请求被抓包重复发送)
        $nonceKey = 'vk_nonce_' . $nonce;
        // 💡 调试模式下放行，方便抓包重发测试
        if (!config('app.debug')) {
            if (Cache::has($nonceKey)) {
                return response()->json([
                    'code' => 403,
                    'msg'  => 'Duplicate request detected',
                    'data' => null,
                    'time' => time(),
                ]);
            }
            Cache::put($nonceKey, 1, 60); // 缓存 60 秒
        }

        // 4. 获取并清洗业务数据
        $input = self::getInputData($request);
        $sortedData = self::formatRequestBody($input);

        // 5. 声明一个变量用于接收后端的明文字符串
        $backendString = "";
        // 将时间戳和随机数混入签名计算
        $expectedSignature = self::signature($sortedData, $timestamp, $nonce, $backendString);
        // 6. 验证签名（使用 hash_equals 防止时序攻击）
        if (!hash_equals($expectedSignature, $signature)) {
            // 基础报错信息
            $responseData = [
                'code' => 403,
                'msg'  => 'Signature verification failed',
                'data' => null,
                'time' => time(),
            ];

            // 🛠️ 核心：开启调试模式时，把底牌放在最外层返回给前端比对
            if (config('app.debug')) {
                $responseData['debug'] = [
                    'client_sign'   => $signature,
                    'server_sign'   => $expectedSignature,
                    'server_string' => $backendString
                ];
            }

            return response()->json($responseData);
        }

        return $next($request);
    }

    protected static function getInputData(Request $request)
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            if ($request->isJson()) {
                return json_decode($request->getContent(), true) ?? [];
            }
            // 💡 完美避开文件对象，只获取普通的表单文本字段
            return $request->post();
        } else {
            return $request->query();
        }
    }

    protected static function normalizeScalar($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format(DateTimeInterface::ATOM);
        }

        if (is_string($value)) {
            return $value;
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_int($value) || is_float($value)) {
            if (is_finite($value)) {
                return (string) $value;
            }
            return '';
        }

        if (is_object($value) || is_resource($value)) {
            return '';
        }

        return (string) $value;
    }

    public static function formatRequestBody($data)
    {
        $data = self::normalizeData($data);
        $data = self::sortArrayKeys($data);
        return $data;
    }

    // 注意这里加了 &$rawString 用来把拼好的明文带出去
    protected function signature($input, $timestamp, $nonce, &$rawString = null): string
    {
        // 构建最终的签名载荷
        $payload = [
            'body'      => $input,
            'nonce'     => $nonce,
            'timestamp' => $timestamp
        ];

        // 原生序列化：默认紧凑型，不带多余空格
        $rawString = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($rawString === false) {
            $rawString = "";
        }

        $signString = $rawString . $this->key;
        return hash_hmac('sha256', $signString, $this->secret);
    }

    protected static function normalizeData($data)
    {
        if ($data === null || $data === "") {
            return "";
        }

        if (is_array($data)) {
            if (empty($data)) {
                return "";
            }

            $result = [];
            foreach ($data as $key => $value) {
                $result[$key] = self::normalizeData($value);
            }
            return $result;
        }

        return self::normalizeScalar($data);
    }

    protected static function sortArrayKeys($array)
    {
        if (is_array($array)) {
            ksort($array);
            foreach ($array as $key => $value) {
                if (is_array($value)) {
                    $array[$key] = self::sortArrayKeys($value);
                }
            }
        }
        return $array;
    }
}
