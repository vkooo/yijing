<?php
namespace Modules\Poster\Services\Api;


use App\Services\BaseService;
use GuzzleHttp\Client;
use Intervention\Image\Exceptions\DecoderException;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use Ramsey\Uuid\Uuid;

class PosterService extends BaseService
{
    protected $width = 360;

    protected $height = 640;

    protected $m = 3;

    protected $deleteFile = [];

    public function generate($bg, $items): string
    {
        $canvas = ImageManager::gd()->create($this->multiple($this->width), $this->multiple($this->height));
        if (!empty($bg["bg_color"])) {
            $canvas->fill($bg["bg_color"]);
        }

        try {
            $fontPath = public_path('font/msyh.ttf');
            usort($items, function($a, $b) {
                return $a['zIndex'] - $b['zIndex'];
            });

            if (!empty($bg["img"])){
                $canvas->place($this->readImage($bg["img"])
                    ->resize($this->multiple($bg["width"]), $this->multiple($bg["height"])));
            }

            foreach ($items as $item){
                if ($item["type"] == "img" && !empty($item["img"])){
                    $canvas->place($this->readImage($this->createRoundedImage($item["img"], $item))->resize($this->multiple($item["width"]), $this->multiple($item["height"])), 'top-left', $this->multiple($item["left"]), $this->multiple($item["top"]));
                }
                if ($item["type"] == "text"){

                    $maxCharsPerLine = $this->calculateMaxChars($this->multiple($item["fontSize"]), $fontPath, $this->multiple($item["width"]));
                    // 将文本分割为多行
//                    preg_match_all('/.{1,' .$maxCharsPerLine. '}/u', $item["text"], $matches);
                    $wrappedText = preg_replace('/.{1,' . $maxCharsPerLine . '}/u', '$0' . "\n", $item["text"]);
//var_dump($wrappedText, $maxCharsPerLine, $item["width"]);
                    // 绘制每一行文本
                    $lines = explode("\n", $wrappedText);
                    $lineHeight = $this->multiple($item["fontSize"] + 5); // 行高，可以根据需要调整
                    foreach ($lines as $index => $line) {
                        $canvas->text($line, $this->multiple($item["left"]), $this->multiple($item["top"]) + $index * $lineHeight, function ($font) use ($item, $fontPath) {
                            /** @var \Intervention\Image\Typography\FontFactory $font */
                            $font->filename($fontPath)
                                ->size($this->multiple($item["fontSize"]))
                                ->color($item["color"])
                                ->align($item["align"]);
                        });
                    }
//                    });
                }
            }
        }catch (DecoderException $exception){
//                var_dump($exception->getTrace());
//                var_dump($exception->getFile());
//                var_dump($exception->getLine());

        }
        $dir = make_dir("poster/invitation/");
        $path = $dir . Uuid::uuid4()->toString() . ".png";
        $canvas->save(public_path($path));

        return config("app.url"). $path;
    }

    protected function createRoundedImage($originalImagePath, $item): string
    {
        if ($item["radius"] == 0){
            return $item["img"];
        }
        $width = $this->multiple($item["width"]);
        $height = $this->multiple($item["height"]);
        $image = $this->readImage($originalImagePath)->resize($width, $height);

        $dir = make_dir("poster/invitation/temp/");
        $path = public_path($dir . Uuid::uuid4()->toString() . ".png");
        $image->toPng()->save($path);
        $this->deleteFile[] = $path;
        $src_img = imagecreatefrompng($path);

        $src_width = imagesx($src_img);
        $src_height = imagesy($src_img);

//        var_dump($item);die;
        $dest_img = imagecreatetruecolor($src_width, $src_height);
        imagesavealpha($dest_img, true);

        $transparent = imagecolorallocatealpha($dest_img, 0, 0, 0, 127);
        imagefill($dest_img, 0, 0, $transparent);

        $corner_radius = $this->multiple($item["radius"]);

        for ($x = 0; $x < $src_width; $x++) {
            for ($y = 0; $y < $src_height; $y++) {
                $rgb = imagecolorat($src_img, $x, $y);
                if ($x < $corner_radius && $y < $corner_radius && sqrt(($corner_radius - $x) * ($corner_radius - $x) + ($corner_radius - $y) * ($corner_radius - $y)) > $corner_radius) {
                    imagesetpixel($dest_img, $x, $y, $transparent);
                } elseif ($x > $src_width - $corner_radius && $y < $corner_radius && sqrt(($src_width - $corner_radius - $x) * ($src_width - $corner_radius - $x) + ($corner_radius - $y) * ($corner_radius - $y)) > $corner_radius) {
                    imagesetpixel($dest_img, $x, $y, $transparent);
                } elseif ($x < $corner_radius && $y > $src_height - $corner_radius && sqrt(($corner_radius - $x) * ($corner_radius - $x) + ($src_height - $corner_radius - $y) * ($src_height - $corner_radius - $y)) > $corner_radius) {
                    imagesetpixel($dest_img, $x, $y, $transparent);
                } elseif ($x > $src_width - $corner_radius && $y > $src_height - $corner_radius && sqrt(($src_width - $corner_radius - $x) * ($src_width - $corner_radius - $x) + ($src_height - $corner_radius - $y) * ($src_height - $corner_radius - $y)) > $corner_radius) {
                    imagesetpixel($dest_img, $x, $y, $transparent);
                } else {
                    imagesetpixel($dest_img, $x, $y, $rgb);
                }
            }
        }

        $save_path = public_path($dir . Uuid::uuid4()->toString() . ".png");

        imagepng($dest_img, $save_path);

        imagedestroy($src_img);
        imagedestroy($dest_img);

        $this->deleteFile[] = $save_path;
        return $save_path;
    }

    protected function readImage(string $source): ImageInterface
    {
        if (preg_match('#^https?://#i', $source)) {
            $response = (new Client())->get($source, [
                'connect_timeout' => 10,
                'timeout' => 30,
            ]);
            $source = (string) $response->getBody();
        }

        return ImageManager::gd()->read($source);
    }

    protected function calculateMaxChars($fontSize, $fontPath, $maxWidth) {
        $testString = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890*中国";
        $box = imagettfbbox($fontSize, 0, $fontPath, $testString);
        $textWidth = abs($box[4] - $box[0]);
        $avgCharWidth = $textWidth / strlen($testString);
        return floor($maxWidth / $avgCharWidth);
    }


    protected function multiple($d){
        return $this->m * $d;
    }
}
