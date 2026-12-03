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


use App\Exceptions\GlobalException;

if ( !function_exists('kefu_is_open_socket') ) {
    /**
     * 客服系统依赖的公共 WebSocket 服务是否已启动。
     *
     * @return bool
     * @throws GlobalException
     */
    function kefu_is_open_socket(): bool
    {
        return socket_is_open();
    }
}

if (!function_exists('kefu_set_register_address') ) {
    /**
     * 设置客服使用的公共 WebSocket Register 地址。
     */
    function kefu_set_register_address()
    {
        socket_set_register_address();
    }
}

if (!function_exists('kefu_is_online') ) {
    /**
     * 用户是否在线
     * @param string|int $uid // 用户唯一标识
     * @return bool
     */
    function kefu_is_online($uid): bool
    {
        return socket_is_online($uid);
    }
}

if (!function_exists('kefu_get_client_ids_by_uid') ) {
    /**
     * 根据用户uid获取client_id
     * @param string|int $uid 用户唯一标识
     * @return array
     */
    function kefu_get_client_ids_by_uid($uid): array
    {
        return socket_get_client_ids_by_uid($uid);
    }
}

if (!function_exists('kefu_send_to_uid') ) {
    /**
     * 根据uid给对方推送消息
     * @param $uid
     * @param $data
     * @return void
     */
    function kefu_send_to_uid($uid, $data)
    {
        socket_send_to_uid($uid, $data);
    }
}

if (!function_exists('kefu_send_to_client_by_uid') ) {
    /**
     * 通过uid获取clientId 给对方推送消息
     * @param $uid
     * @param $data
     * @return void
     */
    function kefu_send_to_client_by_uid($uid, $data)
    {
        socket_send_to_client_by_uid($uid, $data);
    }
}
