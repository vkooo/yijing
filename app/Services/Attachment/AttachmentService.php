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

namespace App\Services\Attachment;

use App\Exceptions\GlobalException;
use App\Models\Attachment\Attachment;
use App\Services\BaseService;
use App\Utils\CryptUtil;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use OSS\OssClient;

class AttachmentService extends BaseService
{
    private $config;

    /**
     * @throws GlobalException
     */
    public function __construct(Attachment $attachment)
    {
        $this->model = $attachment;
        $config = vk_config(
            "attachment_config_method",
            "attachment_config_thumb",
            "attachment_config_ext",
            "attachment_config_size",
            "attachment_config_oss_key",
            "attachment_config_oss_secret",
            "attachment_config_oss_region",
            "attachment_config_oss_bucket",
            "attachment_config_oss_endpoint"
        );
        $this->config = $config;
    }

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = 'id')
    {
        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where) {
                // 按照名称进行搜索
                if (!empty($where['keyword'])) {
                    $query->where('name', 'LIKE', '%' . trim($where['keyword']) . '%');
                }
                // 按状态过滤
                if (!empty($where['category_id'])){
                    $query->where('category_id', $where['category_id']);
                }
                // 按日期范围过滤
                if (!empty($where['date'])) {
                    $query->whereBetween('created_at', $where['date']);
                }
            })->orderByDesc($order);
    }

    public function fileMd5($md5)
    {
        return $this->getOne(["md5" => $md5]);
    }

    /**
     * 例子 $upload = app(AttachmentService:class)->upload($file);
     * @param $file
     * @return Attachment|\Illuminate\Database\Eloquent\Model|void
     * @throws GlobalException
     */
    public function upload($file)
    {
        if($file->isValid()){
            $extension = $file->getClientOriginalExtension() ?: $file->guessExtension();
            $allowExt = $this->config["attachment_config_ext"];
            if ($allowExt){
                if (!in_array($extension, explode("|", $allowExt)))
                    throw new GlobalException("不允许上传此类文件");
            }

            $md5 = md5_file($file);
            if ($attachment = $this->fileMd5($md5)){
                return $attachment;
            }

            $saveDir = str_replace(DIRECTORY_SEPARATOR . "upload" . DIRECTORY_SEPARATOR, '', make_dir());
            $result = Storage::disk('local')
                ->putFileAs($saveDir, $file, $md5.".".$extension);
            if ($result){
                $originalName = $file->getClientOriginalName();  // 文件原名
                $mimeType = $file->getMimeType();
                $fileType = 4;

                $data = [
                    "category_id" => 0,
                    "name" => $originalName,
                    "url" => $result,
                    "storage" => 1,
                    "md5" => $md5,
                    "size" => $file->getSize(),
                ];
                if (strstr($mimeType, "image")) {
                    $fileType = 1;
                    try {
                        $imagePath = $this->getLocalFilePath($result);
                        $image = ImageManager::gd()->read($imagePath);
                        $data["width"] = $image->width();
                        $data["height"] = $image->height();

                        if ($this->shouldGenerateThumb()) {
                            $data['thumb'] = $this->createThumb($image, $result);
                        }
                    } catch (\Throwable $e) {
                        \Log::error("图片解析失败: " . $e->getMessage());
                    }
                } else if (strstr($mimeType, "video")) {
                    $fileType = 2;
                    $videoPath = $this->getLocalFilePath($result);
                    $data["duration"] = $this->extractMediaDuration($videoPath);
                    $data['thumb'] = $this->createLocalVideoCover($videoPath, $result);
                } else if (strstr($mimeType, "audio")) {
                    $fileType = 3;
                    $data["duration"] = $this->extractMediaDuration($this->getLocalFilePath($result));
                }

                $data["fileType"] = $fileType;
                $attachment = Attachment::create($data);
                return $attachment;
            }
            throw new GlobalException("上传失败");
        }
    }

    public function move($input){
        $categoryId = $input["categoryId"];
        $this->model->whereIn("id", $input["ids"])->update([
            "category_id"=> $categoryId
        ]);
    }

    public function editName($input){
        $this->model->where("id", $input["id"])->update([
            "name"=> $input["name"]
        ]);
    }


    public function init(bool $forceOss = false){
        $configuredMethod = (int)$this->config["attachment_config_method"];
        if ($forceOss && $configuredMethod !== 2) {
            throw new GlobalException('OSS 上传尚未开启，请先在附件配置中启用阿里云 OSS');
        }
        $method = $forceOss ? 2 : $configuredMethod;
        $data = [
            "method"=> $method,
            "ext"=> $this->config["attachment_config_ext"],
            "dir"=> make_dir(),
        ];
        // oss上传
        if ($method === 2){
            $data["config"] = array(
                'accessKeyId' => $this->config["attachment_config_oss_key"],
                'accessKeySecret' => $this->config["attachment_config_oss_secret"],
                'region' => $this->config["attachment_config_oss_region"],
                'bucket' => $this->config["attachment_config_oss_bucket"],
                "endpoint" => $this->config["attachment_config_oss_endpoint"],
                "cname" => !empty($this->config["attachment_config_oss_endpoint"])
            );
        }

        $encrypt = app(CryptUtil::class)->encrypt($data);
        return $encrypt;
    }

    public function callback($data)
    {
        $decrypt = app(CryptUtil::class)->decrypt($data);
        if ($decrypt){
            $input = json_decode($decrypt, true);
            $file = $this->fileMd5($input["md5"]);
            if(!$file){
                $url = $input["url"];
                $relativePath = $this->getRelativeUploadPath($url);
                $data = [
                    "category_id" => 0,
                    "name" => $input["name"],
                    "url" => $relativePath,
                    "storage" => 2,
                    "md5" => $input["md5"],
                    "size" => $input["size"],
                ];
                $fileExtension = strtolower(pathinfo($url, PATHINFO_EXTENSION));
                // 图片类型扩展名
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'tiff'];
                // 视频类型扩展名
                $videoExtensions = ['mp4', 'avi', 'mpeg', 'mov', 'wmv', 'mkv'];
                // 音频类型扩展名
                $audioExtensions = ['mp3', 'wav', 'ogg', 'aac', 'flac'];
                $fileType = 4;
                if (in_array($fileExtension, $imageExtensions)) {
                    $fileType = 1;
                    if ($this->shouldGenerateThumb()) {
                        $data['thumb'] = $this->createOssImageThumb($url, $data['url']);
                    }
                } elseif (in_array($fileExtension, $videoExtensions)) {
                    $fileType = 2;
                    $data["duration"] = $this->extractMediaDuration($url);
                    $data['thumb'] = $this->createOssVideoCover($url, $data['url']);
                } elseif (in_array($fileExtension, $audioExtensions)) {
                    $fileType = 3;
                    $data["duration"] = $this->extractMediaDuration($url);
                }
                $data["fileType"] = $fileType;
                $attachment = Attachment::create($data);
                return $attachment;
            }
            return $file;
        }
        return null;
    }

    protected function shouldGenerateThumb(): bool
    {
        return (int)($this->config["attachment_config_thumb"] ?? 2) === 1;
    }

    protected function createThumb($image, string $relativePath): string
    {
        $thumbPath = $this->getThumbPath($relativePath);
        $this->saveCompressedImage(clone $image, $this->getLocalFilePath($thumbPath));

        return $thumbPath;
    }

    protected function createOssImageThumb(string $imageUrl, string $relativeImagePath): ?string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'vk_image_thumb_');
        if ($tempPath === false) {
            \Log::warning('OSS 图片压缩失败: 无法创建临时文件');
            return null;
        }

        $extension = Str::lower(pathinfo($relativeImagePath, PATHINFO_EXTENSION)) ?: 'jpg';
        $compressedPath = $tempPath . '.' . $extension;

        try {
            $response = (new Client())->get($imageUrl, [
                'connect_timeout' => 10,
                'timeout' => 60,
            ]);
            $image = ImageManager::gd()->read($response->getBody()->getContents());
            $this->saveCompressedImage($image, $compressedPath);

            $thumbPath = $this->getThumbPath($relativeImagePath);
            $object = $this->getOssObjectKey($thumbPath);
            $this->createOssClient()->uploadFile(
                $this->config['attachment_config_oss_bucket'],
                $object,
                $compressedPath
            );

            return $thumbPath;
        } catch (\Throwable $e) {
            \Log::error('OSS 图片压缩上传失败: ' . $e->getMessage());
            return null;
        } finally {
            @unlink($tempPath);
            @unlink($compressedPath);
        }
    }

    protected function saveCompressedImage($image, string $destination): void
    {
        $image->scaleDown(width: 300, height: 300)->save($destination, quality: 75);
    }

    protected function getLocalFilePath(string $relativePath): string
    {
        return public_path("upload" . DIRECTORY_SEPARATOR . ltrim($relativePath, DIRECTORY_SEPARATOR));
    }

    protected function getThumbPath(string $relativePath): string
    {
        $dirName = pathinfo($relativePath, PATHINFO_DIRNAME);
        $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
        $filename = pathinfo($relativePath, PATHINFO_FILENAME);
        $thumbName = $filename . "_thumb";
        if (!empty($extension)) {
            $thumbName .= "." . Str::lower($extension);
        }

        if ($dirName === "." || $dirName === DIRECTORY_SEPARATOR) {
            return $thumbName;
        }

        return $dirName . DIRECTORY_SEPARATOR . $thumbName;
    }

    protected function extractMediaDuration(string $source): int
    {
        try {
            $binary = $this->resolveFfmpegBinary();
            $command = sprintf(
                '%s -i %s 2>&1',
                escapeshellarg($binary),
                escapeshellarg($source)
            );
            exec($command, $output, $exitCode);
            $content = implode("\n", $output);

            if (preg_match('/Duration:\s*(\d{2}):(\d{2}):(\d{2}(?:\.\d+)?)/', $content, $matches)) {
                $hours = (int)$matches[1];
                $minutes = (int)$matches[2];
                $seconds = (float)$matches[3];

                return (int)round(($hours * 3600) + ($minutes * 60) + $seconds);
            }

            if ($exitCode !== 0 && empty($content)) {
                \Log::warning("媒体时长解析失败: ffmpeg 无输出");
            }
        } catch (\Throwable $e) {
            \Log::error("媒体时长解析失败: " . $e->getMessage());
        }

        return 0;
    }

    protected function createLocalVideoCover(string $videoPath, string $relativeVideoPath): ?string
    {
        $coverRelativePath = $this->buildVideoCoverPath($relativeVideoPath);
        $coverPath = $this->getLocalFilePath($coverRelativePath);

        return $this->extractVideoCover($videoPath, $coverPath) ? $coverRelativePath : null;
    }

    protected function createOssVideoCover(string $videoUrl, string $relativeVideoPath): ?string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'vk_video_cover_');
        if ($tempPath === false) {
            \Log::warning('视频封面生成失败: 无法创建临时文件');
            return null;
        }
        $jpgPath = $tempPath . '.jpg';

        try {
            if (!$this->extractVideoCover($videoUrl, $jpgPath)) {
                return null;
            }

            $coverRelativePath = $this->buildVideoCoverPath($relativeVideoPath);
            $object = $this->getOssObjectKey($coverRelativePath);
            $this->createOssClient()->uploadFile(
                $this->config['attachment_config_oss_bucket'],
                $object,
                $jpgPath
            );

            return $coverRelativePath;
        } catch (\Throwable $e) {
            \Log::error('OSS 视频封面上传失败: ' . $e->getMessage());
            return null;
        } finally {
            @unlink($tempPath);
            @unlink($jpgPath);
        }
    }

    protected function extractVideoCover(string $source, string $destination): bool
    {
        try {
            $directory = dirname($destination);
            if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
                throw new \RuntimeException('无法创建视频封面目录');
            }

            $command = sprintf(
                '%s -y -ss 0 -i %s -frames:v 1 -q:v 2 %s 2>&1',
                escapeshellarg($this->resolveFfmpegBinary()),
                escapeshellarg($source),
                escapeshellarg($destination)
            );
            exec($command, $output, $exitCode);

            if ($exitCode === 0 && is_file($destination) && filesize($destination) > 0) {
                return true;
            }

            \Log::warning('视频首帧截取失败', [
                'source' => $source,
                'exit_code' => $exitCode,
                'output' => implode("\n", $output),
            ]);
        } catch (\Throwable $e) {
            \Log::error('视频首帧截取失败: ' . $e->getMessage());
        }

        return false;
    }

    protected function createOssClient(): OssClient
    {
        return new OssClient(
            $this->config['attachment_config_oss_key'],
            $this->config['attachment_config_oss_secret'],
            $this->config['attachment_config_oss_endpoint'],
            !empty($this->config['attachment_config_oss_endpoint'])
        );
    }

    protected function buildVideoCoverPath(string $videoPath): string
    {
        $videoPath = $this->normalizeRelativePath($videoPath);
        $directory = pathinfo($videoPath, PATHINFO_DIRNAME);
        $filename = pathinfo($videoPath, PATHINFO_FILENAME) . '_cover.jpg';

        return ($directory === '.' ? '' : trim($directory, '/\\') . DIRECTORY_SEPARATOR) . $filename;
    }

    protected function getRelativeUploadPath(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: $url;
        $path = $this->normalizeRelativePath($path);

        return preg_replace('#^upload/#', '', $path);
    }

    protected function getOssObjectKey(string $relativePath): string
    {
        $relativePath = preg_replace('#^upload/#', '', $this->normalizeRelativePath($relativePath));

        return 'upload/' . $relativePath;
    }

    protected function normalizeRelativePath(string $path): string
    {
        return ltrim(preg_replace('#/+#', '/', str_replace('\\', '/', $path)), '/');
    }

    protected function resolveFfmpegBinary(): string
    {
        $binary = trim((string)env('FFMPEG_BINARY', ''));
        if ($binary !== '') {
            return $binary;
        }

        $whichBinary = trim((string)shell_exec('which ffmpeg 2>/dev/null'));
        if (!empty($whichBinary)) {
            return $whichBinary;
        }

        return 'ffmpeg';
    }

//
//    public function chunk($request)
//    {
//        $md5 = $request->input('identifier');
//        $tmpDir = $this->tmpDir($md5);
//        if ($_GET['identifier']){
//            if ($data = $this->model->where('md5',$md5)->first(['name','storage','url'])){
//                $data['url'] = $this->getUrl($data['url'],$data['storage']);
//                $data['skipUpload'] = true;
//                $data['thumb'] = $data['url'];
//                return $data;//文件已存在
//            }
//            $uploaded = [];
//            for ($i=1;$i<=$request->input('totalChunks');$i++){
//                if ($this->fileExists($tmpDir.$i)){//分块已存在
//                    $uploaded[] = $i;
//                }
//            }
//            return [
//                'skipUpload'=>false,
//                'uploaded'=>$uploaded
//            ];
//        }else{
//            $file = $request->file('upfile');
//            $res = [];
//            $chunkNumber = $request->input('chunkNumber');
//            if(empty($file) || !$file->isValid() || !$request->hasFile('upfile')){
//                throw new GlobalException('文件上传失败');
//            }
//            $this->filePut($tmpDir.$chunkNumber,$file);
//            $res['msg'] = "分块-{$chunkNumber}-已上传";
//            if ($request->input('chunkNumber') == $request->input('totalChunks')){
//                $res['needMerge'] = true;
//                $res['totalChunks'] = $request->input('totalChunks');
//                $res['identifier'] = $request->input('identifier');
//            }
//            return $res;
//        }
//    }
//
//    public function merge($request)
//    {
//        $md5 = $request->input('identifier');
//        $ext = '.'.$request->input('ext');
//
//        $tmpDir = $this->tmpDir($md5);
//        $fileDir = $this->fileDir($md5);
//        $filepath = 'upload'.DIRECTORY_SEPARATOR.$fileDir.$md5.$ext;
//        for ($i=1;$i<=(int)$request->input('totalChunks');$i++){
//            if ($this->fileExists($tmpDir.$i)){//分块已存在
//                $blob = $this->fileContent($tmpDir.$i);
//                file_put_contents(public_path().DIRECTORY_SEPARATOR.$filepath,$blob,FILE_APPEND);
//            }else{
//                $this->fileDelete($fileDir.$ext);
//                throw new GlobalException('文件合并失败');
//            }
//        }
//        for ($i=1;$i<=$request->input('totalChunks');$i++){
//            $this->fileDelete($tmpDir.$i);
//        }
//
//        $storage = 'local';
//        //存入数据库
//        $id = $this->model->createItem([
//            'url'=>$filepath,
//            'create_id' =>request('UserEvent')->id,
//            'fileType'=>$request->input('fileType'),
//            'type'=>$request->input('type'),
//            'md5'=>$request->input('identifier'),
//            'name'=>$request->input('name'),
//            'size'=>$request->input('size'),
//            'ext'=>$request->input('ext'),
//            'storage'=>$storage,
//        ]);
//
//
//        return [
//            'msg'=>'合并成功',
//            'add'=>true,
//            'url'=>$this->getUrl($filepath,$storage),
//            'thumb'=>$this->getUrl($filepath,$storage),
//            'name'=>$request->input('name'),
//        ];
//    }
//
//    function fileContent($filename){
//        return Storage::disk('local')->get($filename);
//    }
//    protected function fileExists($filename){
//        return Storage::disk('local')->exists($filename);
//    }
//    protected function filePut($filename,$file){
//        $bool = Storage::disk('local')->put($filename,file_get_contents($file->getRealPath()));
//        if (!$bool){
//            throw new GlobalException('文件上传失败');
//        }
//    }
//    protected function fileDelete($filename){
//        Storage::disk('local')->delete($filename);
//    }
//
//    protected function tmpDir($md5){
//        $dir = 'tmp'.DIRECTORY_SEPARATOR.$md5.DIRECTORY_SEPARATOR;
//        $this->createDir($dir);
//        return $dir;
//    }
//


}
