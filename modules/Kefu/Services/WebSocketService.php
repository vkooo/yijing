<?php
namespace Modules\Kefu\Services;

use App\GatewayWorker\Contracts\SocketChannelHandler;
use App\Services\BaseService;
use GatewayWorker\Lib\Gateway;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Kefu\Models\KefuMemberRelations;

class WebSocketService extends BaseService implements SocketChannelHandler
{
    const MODE_LIST = [
        "INIT", //初始化
        "PING", // 心跳
        "SEND", // 发送消息
    ];

    /**
     * 处理客服频道消息。
     *
     * @param string $clientId
     * @param array $message
     * @return bool
     */
    public function handleMessage($clientId, array $message): bool
    {
        $identity = $message['identity'] ?? null;
        $handlers = [
            'member' => 'handleMemberMessage',
            'kefu' => 'handleKefuMessage',
        ];

        if (!isset($handlers[$identity])) {
            Log::info("客服频道未识别的连接身份：{$identity}");
            return false;
        }

        $method = $handlers[$identity];
        return $this->$method($clientId, $message);
    }

    /**
     * 处理客服频道连接断开事件。
     *
     * @param string|null $identity
     * @param string|null $id
     * @return void
     */
    public function handleClose($identity, $id)
    {
        $handlers = [
            'member' => 'handleMemberClose',
            'kefu' => 'handleKefuClose',
        ];

        if (!isset($handlers[$identity])) {
            return;
        }

        $method = $handlers[$identity];
        $this->$method($id);
    }

    /**
     * 处理用户数据
     * @param $client_id
     * @param $message
     * @return bool
     */
    public function handleMemberMessage($client_id, $message): bool
    {
        $mode = $message['mode'] ?? null;
        if (!in_array($mode, self::MODE_LIST, true)) {
            return false;
        }

        $memberId = (int)$message['req_member_id'];
        if ($mode !== 'PING') {
            return true;
        }

        $sessionId = $message['session_id'] ?? null;
        if (!is_numeric($sessionId) || (int)$sessionId <= 0) {
            return false;
        }

        try {
            $sessionId = (int)$sessionId;
            $cacheKey = "member_kefu_relation:{$memberId}:{$sessionId}";
            $kefu = Cache::remember($cacheKey, 60, function () use ($memberId, $sessionId) {
                return KefuMemberRelations::where('member_id', $memberId)
                    ->where('session_id', $sessionId)
                    ->select(['kefu_id', 'session_id'])
                    ->first();
            });

            if ($kefu) {
                kefu_send_to_uid("kefu:{$kefu->kefu_id}", [
                    'channel' => 'kefu',
                    'mode' => 'UPDATE_MEMBER_ONLINE',
                    'is_online' => true,
                    'session_id' => $kefu->session_id,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('客服状态更新失败', ['error' => $e->getMessage()]);
        }

        return true;
    }

    /**
     * 处理客服数据
     * @param $client_id
     * @param $message
     * @return bool
     */
    public function handleKefuMessage($client_id, $message): bool
    {
        return in_array($message['mode'] ?? null, self::MODE_LIST, true);
    }

    /**
     * 处理用户断开链接
     * @param $member_id
     * @return void
     */
    public function handleMemberClose($member_id)
    {
        if (!$member_id || Gateway::isUidOnline("member:{$member_id}")) {
            return;
        }

        $cacheKey = "member_kefu_relations:{$member_id}";
        Cache::remember($cacheKey, 60, function() use ($member_id) { // 缓存60秒
            return KefuMemberRelations::where('member_id', $member_id)
                ->select(["kefu_id", "session_id"])
                ->get();
        })->each(function($kefu) {
            kefu_send_to_uid("kefu:{$kefu->kefu_id}", [
                "channel"=> "kefu",
                "mode"=> "UPDATE_MEMBER_ONLINE", // 更新用户在线状态
                "is_online"=> false,
                "session_id"=> $kefu->session_id,
            ]);
        });

    }

    /**
     * 处理客服断开链接
     * @param $uid
     * @return void
     */
    public function handleKefuClose($uid)
    {
        // 客服离线暂无需向会话另一端广播。
    }
}
