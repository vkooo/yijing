<?php

namespace App\Services\Wechat;

use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Services\BaseService;
use EasyWeChat\Kernel\Exceptions\InvalidArgumentException;
use EasyWeChat\Kernel\Exceptions\RuntimeException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\File;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;

class MediaService extends BaseService
{

    const API = "https://api.weixin.qq.com/cgi-bin";
    private $official;

    private $extensions = array(
        "image" => "jpg",
        "voice" => "mp3",
        "video" => "mp4",
    );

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
        $url = self::API . "/material/batchget_material?access_token=" . $accessToken;
        $page = PAGE - 1;

        if ($page != 0) {
            $page = LIMIT * $page;
        }
        try {
            $response = $http->post($url, array(
                "json"=> array(
                    "offset"=> $page,
                    "count"=> LIMIT,
                    "type"=> $where["type"]
                )
            ));
            if ($response->getStatusCode() == 200) {
                $content = $response->getBody()->getContents();
                $result = json_decode($content, true);
                if (($result["errcode"] ?? 0) != 0){
                    throw new GlobalException($result["errmsg"]);
                }
                foreach ($result["item"] as &$item){
                    if ($where["type"] == "video"){
                        $item["thumb_url"] = $this->getMediaByUrl($item["cover_url"], ($item["media_id"] . ".jpeg"));
                    }elseif($where["type"] == "image"){
                        $item["thumb_url"] = $this->getMediaById($item["media_id"], "image");
                    }elseif($where["type"] == "voice"){
                        $item["thumb_url"] = asset("images/voice.png");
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


    public function delete($mediaId)
    {
        $result = $this->official->getClient()->postJson('cgi-bin/material/del_material', ['media_id' => $mediaId])->toArray();
        if (($result["errcode"] ?? 0) != 0){
            throw new GlobalException($result["errmsg"]);
        }
    }

    /**
     * 上传永久素材
     * @throws InvalidArgumentException
     * @throws RuntimeException|GlobalException
     */
    public function uploadMedia($tmp_url, $type){
        if (!$type){
            throw new GlobalException("仅支持上传图片，音频，视频素材");
        }
        $dir = "wechat/material/tmp/";
        make_dir($dir);
        $fileName = pathinfo($tmp_url, PATHINFO_BASENAME);
        try {
            $file = public_path($dir) . $fileName;
            file_put_contents($file, file_get_contents($tmp_url));
            if (!in_array($type, ['image', 'voice', 'video'], true)) {
                throw new GlobalException("仅支持上传图片，音频，视频素材");
            }
            $fields = ['media' => DataPart::fromPath($file)];
            if ($type === 'video') {
                $fields['description'] = json_encode(['title' => $fileName, 'introduction' => $fileName], JSON_UNESCAPED_UNICODE);
            }
            $form = new FormDataPart($fields);
            $result = $this->official->getClient()->request('POST', 'cgi-bin/material/add_material', [
                'query' => ['type' => $type],
                'headers' => $form->getPreparedHeaders()->toArray(),
                'body' => $form->bodyToIterable(),
            ])->toArray();
            File::delete($file);
            if (($result["errcode"] ?? 0) == 0){
                return $result["media_id"];
            }
            throw new GlobalException($result["errmsg"] ?? "上传失败");
        } catch (\Throwable $e) {
            throw new GlobalException($e->getMessage());
        } finally {
            if (isset($file)) {
                File::delete($file);
            }
        }
    }

    /**
     * 根据MediaId 获取素材保持到本地
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function getMediaById($mediaId, $type): ?string
    {
        if (!array_key_exists($type, $this->extensions)) {
            throw new GlobalException("仅支持获取图片，音频，视频素材");
        }
        $extension = $this->extensions[$type];
        $filename = $mediaId . "." . $extension;

        $dir = 'upload' . DIRECTORY_SEPARATOR . 'wechat' . DIRECTORY_SEPARATOR . 'material';
        $path = public_path($dir . DIRECTORY_SEPARATOR . $filename);
        if (!File::exists($path)) {
            $response = $this->official->getClient()->postJson('cgi-bin/material/get_material', [
                'media_id' => $mediaId,
            ]);
            if ($type === 'video') {
                $this->getMediaByUrl($response->toArray()['down_url'], $filename);
            } else {
                $content = $response->getContent();
                $error = json_decode($content, true);
                if (is_array($error) && !empty($error['errcode'])) {
                    throw new GlobalException($error['errmsg'] ?? '获取素材失败');
                }
                make_dir($dir);
                File::put($path, $content);
            }
        }
        return get_full_url($dir . DIRECTORY_SEPARATOR . $filename);
    }

    /**
     * 根据链接 获取素材保持到本地
     */
    public function getMediaByUrl($url, $filename): ?string
    {
        if ($url){
            $dir = 'upload' . DIRECTORY_SEPARATOR . 'wechat' . DIRECTORY_SEPARATOR . 'material' . DIRECTORY_SEPARATOR;
            if (!File::exists(public_path($dir . $filename))){
                make_dir($dir);
                $file = public_path($dir) . $filename;
                file_put_contents($file, file_get_contents($url));
            }
            return get_full_url($dir . $filename);
        }
        return asset("images".DIRECTORY_SEPARATOR."nopictures.jpg");
    }

    /**
     * 上传图文消息图片
     */
    public function uploadArticleImage($url): ?string
    {
        $dir = "wechat".DIRECTORY_SEPARATOR."aterial".DIRECTORY_SEPARATOR."tmp".DIRECTORY_SEPARATOR;
        make_dir($dir);
        $fileName = pathinfo($url, PATHINFO_BASENAME);
        try {
            $file = public_path($dir) . $fileName;
            file_put_contents($file, file_get_contents($url));
            $form = new FormDataPart(['media' => DataPart::fromPath($file)]);
            $result = $this->official->getClient()->request('POST', 'cgi-bin/media/uploadimg', [
                'headers' => $form->getPreparedHeaders()->toArray(),
                'body' => $form->bodyToIterable(),
            ])->toArray();

            File::delete($file);
            if (($result["errcode"] ?? 0) == 0){
                return $result["url"];
            }
            throw new GlobalException($result["errmsg"] ?? "上传失败");
        } catch (\Throwable $e) {
            throw new GlobalException($e->getMessage());
        } finally {
            if (isset($file)) {
                File::delete($file);
            }
        }
    }

}
