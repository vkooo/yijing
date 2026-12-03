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

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class TencentMapUtil
{
    const URL = "https://apis.map.qq.com";

    private static $_instance;    //保存类实例的私有静态成员变量

    //对外提供获取唯一实例的方法
    public static function getInstance(): TencentMapUtil
    {
        //检测类是否被实例化
        if (!(self::$_instance instanceof self)) {
            self::$_instance = new TencentMapUtil();
        }
        return self::$_instance;
    }


    /**
     * 获取IP定位信息
     * @param string $ip
     * @return array
     */
    public function getLocationByIp(string $ip): array
    {
        try {
            $url = self::URL . "/ws/location/v1/ip";
            $client = new Client();
            $response = $client->get($url, [
                'query' => [
                    'ip'  => $ip,
                    'key' => self::key()
                ],
            ]);
            $data = json_decode($response->getBody()->getContents(), true);
            return $this->convertAdcode($data["result"]["ad_info"]["adcode"]);
        }catch (GuzzleException|\Exception $e){
            \Log::error("IP解析错误：" . $e->getMessage());
            return [];
        }
    }

    /**
     * @deprecated 请使用 MapUtil::key()
     */
    public static function key(): string
    {
        return MapUtil::tencentKey();
    }

    /**
     * @deprecated 请使用 MapUtil::referer()
     */
    public static function referer(): string
    {
        return MapUtil::referer();
    }

    protected function convertAdcode($adcode): array
    {
        if (strlen($adcode) !== 6) {
            return [];
        }

        return array(
            'province_code' => substr($adcode, 0, 2) . '0000',
            'city_code'     => substr($adcode, 0, 4) . '00',
            "area_code"  => $adcode,
        );
    }
}
