<?php

namespace App\GatewayWorker\Contracts;

interface SocketChannelHandler
{
    /**
     * 处理指定频道的客户端消息。
     *
     * @param string $clientId
     * @param array $message
     * @return bool 消息被当前频道接受时返回 true
     */
    public function handleMessage($clientId, array $message): bool;

    /**
     * 处理客户端断开事件。
     *
     * @param string|null $identity
     * @param string|null $id
     * @return void
     */
    public function handleClose($identity, $id);
}
