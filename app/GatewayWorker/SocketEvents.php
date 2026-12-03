<?php

namespace App\GatewayWorker;

use App\GatewayWorker\Contracts\SocketChannelHandler;
use GatewayWorker\Lib\Gateway;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SocketEvents
{
    /**
     * BusinessWorker 启动事件。
     *
     * @param mixed $businessWorker
     * @return void
     */
    public static function onWorkerStart($businessWorker)
    {
        echo "\r\n SocketBusinessWorker Start", PHP_EOL;
    }

    /**
     * 客户端连接事件。
     *
     * @param string $client_id
     * @return void
     */
    public static function onConnect($client_id)
    {
        // 等待客户端发送第一条带 JWT 的心跳，再绑定业务 UID。
    }

    /**
     * WebSocket 握手完成事件。
     *
     * @param string $client_id
     * @param mixed $data
     * @return void
     */
    public static function onWebSocketConnect($client_id, $data)
    {
        // 连接在首条业务消息中完成身份验证。
    }

    /**
     * 客户端消息事件。
     *
     * @param string $client_id
     * @param string $message
     * @return void
     */
    public static function onMessage($client_id, $message)
    {
        if (!is_string($message)
            || strlen($message) > (int)config('socket.max_message_bytes', 1048576)) {
            Log::warning('拒绝超出限制的 WebSocket 消息', ['client_id' => $client_id]);
            self::forgetClient($client_id, true);
            return;
        }

        $decoded = base64_decode($message, true);
        $message = $decoded === false ? null : json_decode($decoded, true);
        if (!is_array($message)) {
            Log::info('未识别的 WebSocket 消息格式', ['client_id' => $client_id]);
            self::forgetClient($client_id, true);
            return;
        }

        $channel = $message['channel'] ?? null;
        $handler = self::resolveChannelHandler($channel);
        if (!$handler) {
            Log::info('未识别的 WebSocket 业务频道', [
                'client_id' => $client_id,
                'channel' => is_scalar($channel) ? (string)$channel : null,
            ]);
            self::forgetClient($client_id, true);
            return;
        }

        $auth = app(SocketAuthenticator::class)->authenticate($message);
        if (!$auth) {
            Log::warning('WebSocket 身份验证失败', [
                'client_id' => $client_id,
                'channel' => $channel,
                'identity' => $message['identity'] ?? null,
            ]);
            self::forgetClient($client_id, true);
            return;
        }

        $newlyBound = self::bindClient($client_id, $auth['uid']);
        if ($newlyBound === null) {
            Log::warning('拒绝 WebSocket 连接切换身份', [
                'client_id' => $client_id,
                'uid' => $auth['uid'],
            ]);
            self::forgetClient($client_id, true);
            return;
        }

        try {
            if ($handler->handleMessage($client_id, $message)) {
                self::rememberClientChannel($client_id, $channel);
            } elseif ($newlyBound) {
                self::forgetClient($client_id, false);
            }
        } catch (\Throwable $e) {
            Log::error('WebSocket 频道消息处理失败', [
                'client_id' => $client_id,
                'channel' => $channel,
                'error' => $e->getMessage(),
            ]);
            if ($newlyBound) {
                self::forgetClient($client_id, false);
            }
        }
    }

    /**
     * 客户端断开事件。
     *
     * @param string $client_id
     * @return void
     */
    public static function onClose($client_id)
    {
        Log::info('websocket close connection' . $client_id);

        $uid = Cache::get("websocket:client_id:{$client_id}");
        $channels = Cache::get("websocket:client_channels:{$client_id}", []);
        Cache::delete("websocket:client_id:{$client_id}");
        Cache::delete("websocket:client_channels:{$client_id}");

        if (!$uid) {
            return;
        }

        try {
            Gateway::unbindUid($client_id, $uid);
        } catch (\Throwable $e) {
            Log::warning('WebSocket UID 解绑失败', [
                'client_id' => $client_id,
                'uid' => $uid,
                'error' => $e->getMessage(),
            ]);
        }

        $explode = explode(':', $uid, 2);
        $identity = $explode[0] ?? null;
        $id = $explode[1] ?? null;

        foreach ($channels as $channel) {
            $handler = self::resolveChannelHandler($channel);
            if ($handler) {
                try {
                    $handler->handleClose($identity, $id);
                } catch (\Throwable $e) {
                    Log::error('WebSocket 频道断开处理失败', [
                        'client_id' => $client_id,
                        'channel' => $channel,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * 获取业务频道处理器。
     *
     * @param string|null $channel
     * @return SocketChannelHandler|null
     */
    protected static function resolveChannelHandler($channel)
    {
        if (!$channel) {
            return null;
        }

        if (!is_string($channel) || !preg_match('/^[a-z][a-z0-9_-]*$/i', $channel)) {
            return null;
        }

        $handlerClass = config("socket.channels.{$channel}");
        if (!is_string($handlerClass) || !class_exists($handlerClass)) {
            return null;
        }

        $handler = app($handlerClass);
        if (!$handler instanceof SocketChannelHandler) {
            Log::error("WebSocket 频道处理器未实现 SocketChannelHandler：{$handlerClass}");
            return null;
        }

        return $handler;
    }

    /**
     * 记录当前连接使用过的业务频道，供断开连接时通知对应模块。
     *
     * @param string $clientId
     * @param string $channel
     * @return void
     */
    protected static function rememberClientChannel($clientId, $channel)
    {
        $cacheKey = "websocket:client_channels:{$clientId}";
        $channels = Cache::get($cacheKey, []);

        if (!in_array($channel, $channels, true)) {
            $channels[] = $channel;
            Cache::put($cacheKey, $channels);
        }
    }

    /**
     * 绑定已认证 UID。同一连接不允许切换身份。
     *
     * @return bool|null 新绑定为 true，已绑定同一 UID 为 false，冲突为 null
     */
    protected static function bindClient($clientId, $uid)
    {
        $cacheKey = "websocket:client_id:{$clientId}";
        $boundUid = Cache::get($cacheKey);
        if ($boundUid) {
            return hash_equals((string)$boundUid, (string)$uid) ? false : null;
        }

        Gateway::bindUid($clientId, $uid);
        Cache::put($cacheKey, $uid);
        return true;
    }

    /**
     * 清理连接状态，并可主动关闭未授权连接。
     */
    protected static function forgetClient($clientId, $close)
    {
        if ($close) {
            // 保留缓存到 onClose，以便各频道完成离线通知和清理。
            Gateway::closeClient($clientId);
            return;
        }

        $uid = Cache::get("websocket:client_id:{$clientId}");
        Cache::delete("websocket:client_id:{$clientId}");
        Cache::delete("websocket:client_channels:{$clientId}");

        if ($uid) {
            try {
                Gateway::unbindUid($clientId, $uid);
            } catch (\Throwable $e) {
                Log::warning('清理 WebSocket UID 失败', [
                    'client_id' => $clientId,
                    'uid' => $uid,
                    'error' => $e->getMessage(),
                ]);
            }
        }

    }

}
