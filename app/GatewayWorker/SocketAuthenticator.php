<?php

namespace App\GatewayWorker;

use Tymon\JWTAuth\Facades\JWTAuth;

class SocketAuthenticator
{
    protected $policies;

    public function __construct(array $policies = null)
    {
        $this->policies = $policies ?: config('socket.identities', []);
    }

    /**
     * 验证消息中的 JWT，并返回由签名声明生成的连接身份。
     *
     * @return array|null
     */
    public function authenticate(array $message)
    {
        $token = $message['token'] ?? null;
        if (!is_string($token) || $token === '') {
            return null;
        }

        try {
            $payload = JWTAuth::setToken($token)->getPayload();
        } catch (\Throwable $e) {
            return null;
        }

        return $this->validateClaims($message, [
            'sub' => $payload->get('sub'),
            'role' => $payload->get('role'),
        ]);
    }

    /**
     * 校验客户端声明与 JWT 声明是否完全一致。
     *
     * 公开该纯校验方法，便于不依赖真实 Token 的单元测试。
     *
     * @return array|null
     */
    public function validateClaims(array $message, array $claims)
    {
        $identity = $message['identity'] ?? null;
        if (!is_string($identity) || !isset($this->policies[$identity])) {
            return null;
        }

        $policy = $this->policies[$identity];
        $expectedRole = $policy['role'] ?? null;
        $idField = $policy['id_field'] ?? null;
        $uidPrefix = $policy['uid_prefix'] ?? null;
        if (!$expectedRole || !$idField || !$uidPrefix) {
            return null;
        }

        $subject = $this->normalizeId($claims['sub'] ?? null);
        $requestedId = $this->normalizeId($message[$idField] ?? null);
        if (($claims['role'] ?? null) !== $expectedRole
            || $subject === null
            || $requestedId === null
            || !hash_equals($subject, $requestedId)) {
            return null;
        }

        $subject = (int)$subject;
        return [
            'identity' => $identity,
            'role' => $expectedRole,
            'subject' => $subject,
            'uid' => "{$uidPrefix}:{$subject}",
        ];
    }

    /**
     * 只接受 PHP 整数范围内的正整数 ID，避免浮点数和超大数强制转换后碰撞。
     */
    protected function normalizeId($value): ?string
    {
        if (!is_int($value) && !is_string($value)) {
            return null;
        }

        $value = (string)$value;
        if (!preg_match('/^[1-9][0-9]*$/D', $value)) {
            return null;
        }

        $max = (string)PHP_INT_MAX;
        if (strlen($value) > strlen($max)
            || (strlen($value) === strlen($max) && strcmp($value, $max) > 0)) {
            return null;
        }

        return $value;
    }
}
