<?php
namespace Modules\Poster\Services\Admin;


use App\Services\BaseService;
use Modules\Poster\Models\Product;

class ProductService extends BaseService
{
    public function __construct(Product $product)
    {
        $this->model = $product;
    }

    public function findById($id = null, array $field = array("*"))
    {
        $data = $result["data"] = parent::findById($id);

        if (empty($data)){
            $result["items"] = [
                [
                    "height" => 99,
                    "width" => 99,
                    "left" => 225,
                    "top" => 444,
                    "type" => "qrcode",
                ],
                [
                    "height" => 57,
                    "width" => 57,
                    "left" => 21,
                    "top" => 448,
                    "type" => "head",
                ],
                [
                    "color" => "#333333",
                    "text" => "[昵称]",
                    "fontSize" => 16,
                    "height" => 23,
                    "width" => 73,
                    "left" => 89,
                    "top" => 456,
                    "type" => "text",
                ],
                [
                    "color" => "#B6B6B6",
                    "text" => "推荐给你一个宝贝",
                    "fontSize" => 12,
                    "height" => 17,
                    "width" => 99,
                    "left" => 88,
                    "top" => 488,
                    "type" => "text",
                ],
                [
                    "color" => "#FD0000",
                    "text" => "￥[商品销售价]",
                    "fontSize" => 20,
                    "height" => 25,
                    "width" => 136,
                    "left" => 21,
                    "top" => 518,
                    "type" => "text",
                ],
                [
                    "color" => "#BBBBBB",
                    "text" => "原价:￥[商品市场价]",
                    "fontSize" => 14,
                    "height" => 19,
                    "width" => 128,
                    "left" => 158,
                    "top" => 524,
                    "type" => "text",
                ],
                [
                    "height" => 302,
                    "width" => 302,
                    "left" => 20,
                    "top" => 65,
                    "type" => "pro_img",
                ],
                [
                    "color" => "#000000",
                    "text" => "[商品名称]",
                    "fontSize" => 16,
                    "height" => 42,
                    "width" => 302,
                    "left" => 20,
                    "top" => 386,
                    "type" => "text",
                ],
            ];

        }

        return $result;
    }

    public function status($id, $status)
    {
        $this->model->where("default", 2)->update(["default"=> 1]);
        $this->model->find($id)->update(["default"=> $status]);
    }
}
