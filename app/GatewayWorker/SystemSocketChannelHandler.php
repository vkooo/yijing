<?php

namespace App\GatewayWorker;

use App\GatewayWorker\Contracts\SocketChannelHandler;

class SystemSocketChannelHandler implements SocketChannelHandler
{
    /**
     * 处理公共系统频道消息。
     *
     * @param string $clientId
     * @param array $message
     * @return bool
     */
    public function handleMessage($clientId, array $message): bool
    {
        return ($message['mode'] ?? null) === 'PING'
            && ($message['identity'] ?? null) === 'member';
    }

    /**
     * 系统频道暂不处理断开事件。
     *
     * @param string|null $identity
     * @param string|null $id
     * @return void
     */
    public function handleClose($identity, $id)
    {
        //
    }
}
