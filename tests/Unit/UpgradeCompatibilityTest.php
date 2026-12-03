<?php

namespace Tests\Unit;

use App\Services\Attachment\AttachmentService;
use App\Services\Wechat\ReplyKeywordService;
use EasyWeChat\OfficialAccount\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Intervention\Image\ImageManager;
use Mockery;
use Modules\Poster\Services\Api\PosterService;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class UpgradeCompatibilityTest extends TestCase
{
    public function testHttpMiddlewareAllowsRequestsWithoutALanguageHeader(): void
    {
        Route::get('/__upgrade_ping', fn () => response()->json(['ok' => true]));

        $this->get('/__upgrade_ping')->assertOk()->assertJson(['ok' => true]);
    }

    public function testLegacyModulesAndTheirRoutesAreLoaded(): void
    {
        $this->assertCount(5, $this->app['modules']->allEnabled());
        $paths = array_map(fn ($route) => $route->uri(), $this->app['router']->getRoutes()->getRoutes());
        $this->assertNotEmpty(preg_grep('#^ser_kefu/#', $paths));
        $this->assertSame(\App\Models\Member\Member::class, $this->app['auth']->createUserProvider('api')->getModel());
    }

    public function testImageThumbnailsKeepAspectRatioAndPreserveTheOriginal(): void
    {
        $directory = sys_get_temp_dir() . '/vk-image-upgrade-' . bin2hex(random_bytes(6));
        mkdir($directory . '/upload', 0777, true);
        $this->app->usePublicPath($directory);
        try {
            $service = (new ReflectionClass(AttachmentService::class))->newInstanceWithoutConstructor();
            $image = ImageManager::gd()->create(600, 200)->fill('#ff0000');
            $path = (new ReflectionMethod($service, 'createThumb'))->invoke($service, $image, 'sample.png');
            $thumb = ImageManager::gd()->read($directory . '/upload/' . $path);

            $this->assertSame(300, $thumb->width());
            $this->assertSame(100, $thumb->height());
            $this->assertSame(600, $image->width());

            $small = ImageManager::gd()->create(40, 20);
            (new ReflectionMethod($service, 'saveCompressedImage'))->invoke($service, $small, $directory . '/small.png');
            $this->assertSame(40, ImageManager::gd()->read($directory . '/small.png')->width());
        } finally {
            File::deleteDirectory($directory);
        }
    }

    public function testPosterGenerationSupportsRoundedImageLayers(): void
    {
        $directory = sys_get_temp_dir() . '/vk-poster-upgrade-' . bin2hex(random_bytes(6));
        mkdir($directory);
        $this->app->usePublicPath($directory);
        try {
            $source = $directory . '/source.png';
            ImageManager::gd()->create(30, 30)->fill('#ff0000')->save($source);
            $url = (new PosterService())->generate(['bg_color' => '#ffffff'], [[
                'type' => 'img', 'img' => $source, 'width' => 20, 'height' => 20,
                'left' => 0, 'top' => 0, 'radius' => 5, 'zIndex' => 0,
            ]]);
            $poster = ImageManager::gd()->read($directory . parse_url($url, PHP_URL_PATH));

            $this->assertSame(1080, $poster->width());
            $this->assertSame(1920, $poster->height());
            $this->assertSame('ffffff', $poster->pickColor(0, 0)->toHex());
            $this->assertSame('ff0000', $poster->pickColor(30, 30)->toHex());
        } finally {
            File::deleteDirectory($directory);
        }
    }

    public function testWechatSignedCallbackReturnsAnXmlReply(): void
    {
        $token = 'upgrade-test-token';
        $timestamp = (string) time();
        $nonce = 'upgrade-test';
        $parts = [$token, $timestamp, $nonce];
        sort($parts, SORT_STRING);
        $query = http_build_query(['timestamp' => $timestamp, 'nonce' => $nonce, 'signature' => sha1(implode('', $parts))]);
        $xml = '<xml><ToUserName>official</ToUserName><FromUserName>member</FromUserName><MsgType>text</MsgType><Content>hello</Content></xml>';
        $request = Request::create('/wechat/officialServe?' . $query, 'POST', [], [], [], ['CONTENT_TYPE' => 'text/xml'], $xml);
        $sdk = new Application(['app_id' => 'test-app', 'secret' => 'test-secret', 'token' => $token]);
        $sdk->setRequestFromSymfonyRequest($request);
        $this->app->instance('easywechat.official_account', $sdk);
        $replies = Mockery::mock(ReplyKeywordService::class);
        $replies->shouldReceive('findByKeyword')->once()->with('hello')
            ->andReturn(['type' => 'text', 'data' => json_encode(['content' => '升级成功'])]);
        $this->app->instance(ReplyKeywordService::class, $replies);

        $response = $this->app->make('wechat.official')->serve();

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('升级成功', $response->getContent());
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
    }

    public function testWechatMaterialsUseTheNewClientForUploadsAndDownloads(): void
    {
        $directory = sys_get_temp_dir() . '/vk-wechat-upgrade-' . bin2hex(random_bytes(6));
        mkdir($directory);
        $this->app->usePublicPath($directory);
        try {
            $source = $directory . '/source.png';
            ImageManager::gd()->create(10, 10)->save($source);
            $image = file_get_contents($source);
            $http = new \Symfony\Component\HttpClient\MockHttpClient(function ($method, $url) use ($image) {
                if (str_contains($url, 'get_material')) {
                    return new \Symfony\Component\HttpClient\Response\MockResponse($image, ['response_headers' => ['content-type: image/png']]);
                }

                return new \Symfony\Component\HttpClient\Response\MockResponse(json_encode([
                    'media_id' => 'test-media', 'url' => 'https://example.test/article.png',
                ]), ['response_headers' => ['content-type: application/json']]);
            }, 'https://api.weixin.qq.com/');
            $sdk = new Application(['app_id' => 'test-app', 'secret' => 'test-secret']);
            $sdk->setClient(new \EasyWeChat\Kernel\HttpClient\AccessTokenAwareClient($http));
            $this->app->instance('easywechat.official_account', $sdk);
            $config = Mockery::mock(\App\Services\System\SystemConfigService::class);
            $config->shouldReceive('getConfigValues')->once()->with(['system_config_basic_appurl'])
                ->andReturn('https://example.test');
            $this->app->instance(\App\Services\System\SystemConfigService::class, $config);
            $service = new \App\Services\Wechat\MediaService();

            $this->assertSame('test-media', $service->uploadMedia($source, 'image'));
            $this->assertSame('https://example.test/article.png', $service->uploadArticleImage($source));
            $this->assertSame('https://example.test/upload/wechat/material/test-media.jpg', $service->getMediaById('test-media', 'image'));
            $this->assertSame($image, file_get_contents($directory . '/upload/wechat/material/test-media.jpg'));
        } finally {
            File::deleteDirectory($directory);
        }
    }
}
