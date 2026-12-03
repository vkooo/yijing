<?php

namespace App\Services\Wechat;

use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Services\BaseService;
use EasyWeChat\Kernel\Exceptions\HttpException;

class OfficialService extends BaseService
{

    private $config;

    public function __construct()
    {
        $this->config = config("wechatApp");
    }

    /**
     * 自定义菜单
     * @return void
     * @throws GlobalException
     */
    public function publishMenu()
    {
        $menu = $this->config["menu"];

        try {
            $result = app("wechat.official")->getClient()->postJson('cgi-bin/menu/create', $menu)->toArray();
            if ($result["errmsg"] !== "ok"){
                throw new GlobalException($result["errmsg"]);
            }
        }catch (HttpException $ex){
            throw new GlobalException($ex->getMessage());
        }
    }

    /**
     * 上传校验文件
     * @param $file
     * @return mixed
     * @throws GlobalException
     */
    public function file($file)
    {
        try {
            $originalName = $file->getClientOriginalName();
            $extension = $file->extension();
            if ($extension != "txt"){
                throw new GlobalException("校验文件不正确");
            }
            $file->move(public_path(), $originalName);
            return $originalName;
        }catch (\Exception $ex){
            throw new GlobalException($ex->getMessage());
        }
    }

}
