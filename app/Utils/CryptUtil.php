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

namespace App\Utils;

class CryptUtil
{
    /**
     * 加密方式
     * @var string
     */
    private $method = 'AES-256-CBC';
    /**
     * 固定的key
     * @var string
     */
    private $key = 'vk666';

    public function __construct()
    {
        $key = config('vkservice.encryption_key')? config('vkservice.encryption_key'): $this->key;
        $this->key = hash('sha256', $key, true);
    }
    // 加密方法
    public function encrypt($data)
    {
        if (is_array($data)){
            $data = json_encode($data);
        }
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->method)); // 随机生成IV
        $encrypted = openssl_encrypt($data, $this->method, $this->key, OPENSSL_RAW_DATA, $iv);
        $finalData = base64_encode($iv . $encrypted); // 将IV和加密数据连接后base64编码
        return $finalData;
    }

    // 解密方法
    public function decrypt($data)
    {
        try {
            $data = base64_decode($data);
            $iv_length = openssl_cipher_iv_length($this->method);
            $iv = substr($data, 0, $iv_length); // 提取IV
            $encrypted = substr($data, $iv_length); // 提取加密数据
            return openssl_decrypt($encrypted, $this->method, $this->key, OPENSSL_RAW_DATA, $iv);
        }catch (\Exception $e){
            return null;
        }
    }
}
