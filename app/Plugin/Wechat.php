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

namespace App\Plugin;

use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Models\Member\MemberThird;
use App\Services\System\Auth\SystemAuthService;
use App\Services\Wechat\ReplyKeywordService;
use EasyWeChat\Kernel\Exceptions\HttpException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Symfony\Bridge\PsrHttpMessage\Factory\HttpFoundationFactory;

class Wechat{

    private $app;

    /**
     * 1公众号 official_account
     * 2小程序 mini_program
     * 3App open_platform
     * @var mixed
     */
    private $appType;

    private $appTypes = array(
        "official"=> "official_account",
        "mini"=> "mini_app",
        "app"=> "open_platform",
    );


    private $message;

    public function __construct($type){
        $this->appType = $type;

        $appType = $this->appTypes[$type];
        $this->app = app('easywechat.' . $appType);
    }

    public function __get($name)
    {
        return $this->app->$name;
    }

    public function __isset($name)
    {
        return isset($this->app->$name);
    }

    public function __call($name, $arguments)
    {
        return call_user_func_array([$this->app, $name], $arguments);
    }

    //  服务端认证
    public function serve()
    {

        $server = $this->app->getServer();
        $server->with(function ($message) {
            $message = $message->toArray();
            Log::info("解析微信公众号服务器回执信息:=====>" . json_encode($message));
            // 用户的 openid
            Log::info("openid:=====>" . $message['FromUserName']);
            // 消息类型：event, text....
            Log::info("MsgType:=====>" . $message['MsgType']);
            Log::info("Event:=====>" . ($message['Event'] ?? ''));

            $this->message = $message;
            if ($message['MsgType'] == "event"){
                return $this->event($message);
            }else if($message['MsgType'] == "text"){
                // 关键词回复
                $reply = app(ReplyKeywordService::class)->findByKeyword($message['Content']);

                Log::info(json_encode($reply));
                if ($reply){
                    return $this->sendReply($reply);
                }
            }
            return "";
        });
        return (new HttpFoundationFactory())->createResponse($server->serve());
    }

    protected function getScene(){
        $scene = str_replace("qrscene_","",$this->message['EventKey']);
        return $scene;
    }

    protected function event($message){
        $openid = $message['FromUserName'];

        $third = MemberThird::where("openid", $openid)
            ->where("platform", 1)->first();
        $memberId = $third?->member_id;

        switch ($message["Event"]){
            // 关注
            case "subscribe":
                // $member_id = $this->getScene();
                try {
                    $reply = config("wechatApp.replySubscribe");
                    $send = $this->sendReply($reply);
                    // 数据库不存在这个用户
                    if (!$memberId){
                        $result = $this->app->getClient()->get('cgi-bin/user/info', [
                            'query' => ['openid' => $openid, 'lang' => 'zh_CN'],
                        ])->toArray();
                        $userinfo = array(
                            "openid"=> $openid,
                            "platform"=> 1,
                            "nickname"=> "微信用户-" . make_random_string(4),
                        );
                        if (($result["errcode"] ?? 0) == 0) {
                            $userinfo["unionid"] = $result["unionid"] ?? null;
                        }
                        $member = app(SystemAuthService::class)->third($userinfo);
                        $memberId = $member->id;
                    }

                    if ($memberId){
                        Member::find($memberId)
                            ->update([
                                "subscribe"=> 1,
                            ]);
                    }
                    if ($send){
                        return $send;
                    }
                }catch (GuzzleException|GlobalException $exception){
                    Log::error("关注公众号失败:=====>" . $exception->getMessage());
                    break;
                }
                break;
            // 取消关注
            case "unsubscribe":
                if ($memberId){
                    Member::find($memberId)
                        ->update(["subscribe"=> 0]);
                }
                break;
            // 取消关注
            case "CLICK":
                // 关键词回复
                $reply = app(ReplyKeywordService::class)
                    ->findByKeyword($message['EventKey']);

                Log::info(json_encode($reply));
                if ($reply){
                    return $this->sendReply($reply);
                }
                break;
        }
    }

    public function sendReply($reply)
    {
        $type = $reply['type'] ?? null;
        $data = $reply['data'] ?? [];
        if (is_string($data)) {
            $data = json_decode($data, true) ?: [];
        }
        if ($type === 'text') {
            return $data['content'] ?? '';
        }
        if (in_array($type, ['image', 'voice', 'video'], true)) {
            return [
                'MsgType' => $type,
                ucfirst($type) => ['MediaId' => $data['media_id']],
            ];
        }
        if ($type === 'news') {
            $article = $this->app->getClient()->postJson('cgi-bin/freepublish/getarticle', [
                'article_id' => $data['article_id'],
            ])->toArray();
            $items = array_map(function ($item) {
                return [
                    'Title' => $item['title'],
                    'Description' => $item['digest'] ?? '',
                    'PicUrl' => $item['thumb_url'] ?? '',
                    'Url' => $item['url'],
                ];
            }, array_slice($article['news_item'] ?? [], 0, 1));

            return ['MsgType' => 'news', 'ArticleCount' => count($items), 'Articles' => $items];
        }

        return null;
    }

    /**
     * Oauth2授权登录
     * @param $params
     * @return array
     * @throws GlobalException
     */
    public function authorize($params): array
    {
        try {
            //公众号
            if ($this->appType == "official") {
                $http = new Client();
                $url = 'https://api.weixin.qq.com/sns/oauth2/access_token?' . http_build_query([
                    'appid' => $this->app->getConfig()->get('app_id'),
                    'secret' => $this->app->getConfig()->get('secret'),
                    'code' => $params['code'],
                    'grant_type' => 'authorization_code',
                ]);
                $response = $http->get($url);
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                if (isset($result["is_snapshotuser"]) && $result["is_snapshotuser"] == 1) {
                    throw new GlobalException("虚拟用户");
                }
                if (isset($result["openid"])) {
                    $url = "https://api.weixin.qq.com/sns/userinfo?access_token={$result["access_token"]}&openid={$result["openid"]}&lang=zh_CN";
                    $response = (new Client())->get($url);
                    $content = $response->getBody()->getContents();
                    $result = json_decode($content, true);
                    if (($result["errcode"] ?? 0) == 0) {
                        return array(
                            "unionid" => $result["unionid"] ?? null,
                            "openid" => $result["openid"],
                            "nickname" => $result["nickname"],
                            "avatar" => $result["headimgurl"],
                            "platform" => 1,
                        );
                    }
                    throw new GlobalException($result["errmsg"]);
                }
                throw new GlobalException($result["errmsg"]);
            }else if ($this->appType == "mini"){
                // 小程序
                $result = $this->app->getUtils()->codeToSession($params["code"]);
                return array(
                    "unionid"=> $result["unionid"] ?? null,
                    "openid"=> $result["openid"],
                    "platform"=> 2,
                );
            }else{
                $access_token = $params["access_token"];
                $openid = $params["openid"];
                if (!empty($openid)) {
                    $url = "https://api.weixin.qq.com/sns/userinfo?access_token={$access_token}&openid={$openid}&lang=zh_CN";
                    $response = (new Client())->get($url);
                    $content = $response->getBody()->getContents();
                    $result = json_decode($content, true);
                    if (($result["errcode"] ?? 0) == 0) {
                        return array(
                            "unionid" => $result["unionid"] ?? null,
                            "openid" => $result["openid"],
                            "nickname" => $result["nickname"],
                            "avatar" => $result["headimgurl"],
                            "platform" => 1,
                        );
                    }
                    throw new GlobalException($result["errmsg"]);
                }
            }
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                // 请求失败，获取错误原因
                $errorResponse = $e->getResponse();
                $errorBody = $errorResponse->getBody();
            } else {
                // 请求异常，获取异常信息
                $errorBody = $e->getMessage();
            }
            throw new GlobalException($errorBody);
        } catch (GuzzleException $e) {
            throw new GlobalException($e->getMessage());
        }catch (HttpException $e) {
            throw new GlobalException($e->getMessage());
        }
        return [];
    }

    /**
     * 获取小程序手机号
     * @param $params
     * @return array
     * @throws GlobalException|GuzzleException
     */
    public function getUserPhoneNumber($params): array
    {
        $code = $params['code'];
        $iv = $params['iv'];
        $encryptedData = $params['encryptedData'];
        // 1. 获取 session_key 和 unionid
        $response = (new Client)->get('https://api.weixin.qq.com/sns/jscode2session', [
            'query' => [
                'appid' => $this->app->getConfig()->get('app_id'),
                'secret' => $this->app->getConfig()->get('secret'),
                'js_code' => $code,
                'grant_type' => 'authorization_code',
            ]
        ]);

        $sessionInfo = json_decode((string)$response->getBody(), true);
        if (isset($sessionInfo['errcode'])) {
            throw new GlobalException("获取手机号失败");
        }
        $sessionKey = $sessionInfo['session_key'];
        // 2. 解密手机号数据
        $decryptedData = $this->decryptData($encryptedData, $iv, $sessionKey, $this->app->getConfig()->get('app_id'));
        if(!$decryptedData){
            throw new GlobalException("获取手机号失败");
        }
        $mobile = $decryptedData["phoneNumber"];
        return array(
            'unionid' => $sessionInfo['unionid'] ?? null,
            "openid"=> $sessionInfo["openid"],
            "platform"=> 2,
            "mobile"=> $mobile,
        );
    }

    public function getAccessToken(): string
    {
        return $this->app->getAccessToken()->getToken();
    }

    /**
     * 发送模版消息
     * @param $data
     * @return mixed
     */
    public function templateMessageSend($data){
        return $this->app->getClient()->postJson('cgi-bin/message/template/send', $data)->toArray();
    }

    /**
     * 检验数据的真实性，并且获取解密后的明文.
     * @param $encryptedData string 加密的用户数据
     * @param $iv string 与用户数据一同返回的初始向量
     *
     * @return int 成功0，失败返回对应的错误码
     */
    private function decryptData(string $encryptedData, string $iv, $sessionKey, $appid) {
        if (strlen($sessionKey) != 24) {
            return false;
        }
        if (strlen($iv) != 24) {
            return false;
        }

        $aesKey = base64_decode($sessionKey);
        $aesIV = base64_decode($iv);
        $aesCipher = base64_decode($encryptedData);
        $result = openssl_decrypt($aesCipher, "AES-128-CBC", $aesKey, 1, $aesIV);

        $dataObj = json_decode($result, true);
        if ($dataObj == NULL || $dataObj["watermark"]["appid"] != $appid) {
            return false;
        }

        return $dataObj;
    }
}
