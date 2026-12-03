<?php

namespace App\Services\Wechat;

use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Services\BaseService;
use EasyWeChat\Kernel\Exceptions\HttpException;
use EasyWeChat\Kernel\Exceptions\InvalidArgumentException;
use EasyWeChat\Kernel\Exceptions\RuntimeException;
use EasyWeChat\Kernel\Messages\Article;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class DraftService extends BaseService
{

    const API = "https://api.weixin.qq.com/cgi-bin";
    private $official;

    public function __construct()
    {

        $this->official = app("wechat.official");
    }

    /**
     * @throws GlobalException
     */
    public function lists(array $where = []): array
    {

        $http = new Client();
        $accessToken = $this->official->getAccessToken();
        // 获取草稿的列表
        $url = self::API . "/draft/batchget?access_token=" . $accessToken;
        $page = PAGE - 1;

        if ($page != 0) {
            $page = LIMIT * $page;
        }
        try {
            $response = $http->post($url, array(
                "json"=> array(
                    "offset"=> $page,
                    "count"=> LIMIT,
                    "no_content"=> 1
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                if (($result["errcode"] ?? 0) != 0){
                    throw new GlobalException($result["errmsg"]);
                }
                foreach ($result["item"] as &$item){
                    foreach ($item["content"]["news_item"] as &$value){
                        $value["thumb_url"] = app(MediaService::class)->getMediaById($value['thumb_media_id'], "image");
                    }
                }
                return $result["item"];
            }
            return [];
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }
    }

    /**
     * @throws GlobalException
     */
    public function create(array $params)
    {
        try {
            $accessToken = $this->official->getAccessToken();
            $url = self::API . "/draft/add?access_token=" . $accessToken;

            $data = $params["data"];
            $pattern = '/<img.*?src=["\'](https?:\/\/.*?\.(?:png|jpg|jpeg|gif))["\'].*?>/i';

            foreach ($data as &$datum){
                $datum["content"] = preg_replace_callback($pattern, function($match) {
                    $url = app(MediaService::class)->uploadArticleImage($match[1]);
                    return str_replace($match[1], $url, $match[0]);
                }, $datum["content"]);
            }
            $response = (new Client())->post($url, array(
                "body"=> json_encode(array(
                    "articles"=> $params["data"],
                ), JSON_UNESCAPED_UNICODE),
                "headers"=> array(
                    "Content-type" => 'application/json;charset=utf-8',
                    "timeout"=> 10
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                if (($result["errcode"] ?? 0) != 0){
                    throw new GlobalException($result["errmsg"]);
                }
            }
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }
    }

    /**
     * @throws GlobalException
     */
    public function update(array $params)
    {
        throw new GlobalException("请前往微信公众号后台修改");
        $mediaId = $params["mediaId"];
        try {
            $accessToken = $this->official->getAccessToken();
            $url = self::API . "/draft/update?access_token=" . $accessToken;
            foreach ($params["data"] as $index => $datum){

                if ($datum['update_thumb_url']){
                    $datum["thumb_media_id"] = app()->make(MediaService::Class)->uploadMedia($datum['thumb_url'], "image");
                }

                unset($datum['thumb_url']);

                $data = array(
                    "articles"=> $datum,
                    "media_id"=> $mediaId,
                );
                if ($datum["draft"]){
                    $data["index"] = $index;
                }
                $response = (new Client())->post($url, array(
                    "body"=> json_encode($data, JSON_UNESCAPED_UNICODE),
                    "headers"=> array(
                        "Content-type" => 'application/json;charset=utf-8',
                        "timeout"=> 10
                    )
                ));
                if ($response->getStatusCode() == 200) {
                    $content = $response->getBody()->getContents();
                    $result = json_decode($content, true);
                    if (($result["errcode"] ?? 0) != 0){
                        throw new GlobalException($result["errmsg"]);
                    }
                }
            }
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }

    }

    public function findById($id = null, array $field = array("*"))
    {
        try {
            $accessToken = $this->official->getAccessToken();
            $url = self::API . "/draft/get?access_token=" . $accessToken;
            $response = (new Client())->post($url, array(
                "json"=> array(
                    "media_id"=> $id,
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                foreach ($result["news_item"] as &$value){
                    $value["thumb_url"] = app(MediaService::class)->getMediaById($value['thumb_media_id'], "image");
                    $value["draft"] = true;
                }
                return $result["news_item"];
            }
            return [];
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }
    }

    public function delete($mediaId)
    {
         try {
             $accessToken = $this->official->getAccessToken();
             $url = self::API . "/draft/delete?access_token=" . $accessToken;
             $response = (new Client())->post($url, array(
                 "json"=> array(
                     "media_id"=> $mediaId,
                 )
             ));
             if ($response->getStatusCode() == 200) {
                 $content = $response->getBody()->getContents();
                 $result = json_decode($content, true);
                 if (($result["errcode"] ?? 0) != 0){
                     throw new GlobalException($result["errmsg"]);
                 }
             }
             return [];
         }catch (GuzzleException $e){
             throw new GlobalException($e->getMessage());
         } catch (InvalidArgumentException|RuntimeException $e) {
             throw new GlobalException($e->getMessage());
         }

    }

    public function freepublish($mediaId)
    {
        try {
            $accessToken = $this->official->getAccessToken();
            $url = self::API . "/freepublish/submit?access_token=" . $accessToken;
            $response = (new Client())->post($url, array(
                "json"=> array(
                    "media_id"=> $mediaId,
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                if (($result["errcode"] ?? 0) != 0){
                    throw new GlobalException($result["errmsg"]);
                }
            }
            return [];
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }
    }

    public function freepublishlists(array $input = [])
    {

        $http = new Client();
        $accessToken = $this->official->getAccessToken();
        // 获取草稿的列表
        $url = self::API . "/freepublish/batchget?access_token=" . $accessToken;
        $page = PAGE - 1;

        if ($page != 0) {
            $page = LIMIT * $page;
        }
        try {
            $response = $http->post($url, array(
                "json"=> array(
                    "offset"=> $page,
                    "count"=> LIMIT,
                    "no_content"=> 1
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);

                foreach ($result["item"] as &$item){
                    foreach ($item["content"]["news_item"] as &$value){
                        $value["thumb_url"] = app(MediaService::class)->getMediaById($value['thumb_media_id'], "image");
                    }
                }
                return $result["item"];
            }
            return [];
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }
    }
    public function freepublishdelete($articleId)
    {
        try {
            $accessToken = $this->official->getAccessToken();
            $url = self::API . "/freepublish/delete?access_token=" . $accessToken;
            $response = (new Client())->post($url, array(
                "json"=> array(
                    "article_id"=> $articleId,
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                if (($result["errcode"] ?? 0) != 0){
                    throw new GlobalException($result["errmsg"]);
                }
            }
            return [];
        }catch (GuzzleException $e){
            throw new GlobalException($e->getMessage());
        } catch (InvalidArgumentException|RuntimeException $e) {
            throw new GlobalException($e->getMessage());
        }

    }
}
