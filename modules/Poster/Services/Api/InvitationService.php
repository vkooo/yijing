<?php
namespace Modules\Poster\Services\Api;


use App\Services\BaseService;
use Modules\Poster\Models\Invitation;
use Ramsey\Uuid\Uuid;

class InvitationService extends BaseService
{

    protected $service;
    protected $deleteFile = [];
    public function __construct(Invitation $model, PosterService $service)
    {
        $this->model = $model;
        $this->service = $service;
    }

    public function generate($id): string
    {
        $data = parent::findById($id);
        $member = request("member");

        $items = array_map(function ($item) use ($member){
            if ($item["type"] == "qrcode") {
                $item["img"] = public_path("member/invitation/{$member->id}.png");
                $item["type"] = "img";
            }
            if ($item["type"] == "head") {
                $item["img"] = $member->avatar;
                $item["type"] = "img";
            }
            if ($item["type"] == "text") {
                $item["text"] = str_replace([
                    "{:昵称}"
                    , "{:名称}"
                ], [
                    $member->nickname
                    , $member->realname
                ], $item["text"]);
            }
            return $item;
        }, $data->items);
        $bg = array(
            "img"=> $data->bg,
            "width"=> $data->bg_width,
            "height"=> $data->bg_height,
            "bg_color"=> $data->bg_color
        );
        return $this->service->generate($bg, $items);
    }

}
