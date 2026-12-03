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

namespace App\Services\Product;


use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Member\MemberLevel;
use App\Models\Product\Product;
use App\Models\Product\ProductAttr;
use App\Models\Product\ProductAttrValue;
use App\Models\Product\ProductGroup;
use App\Models\Product\ProductGuarantee;
use App\Services\BaseService;
use App\Services\Member\MemberLevelService;
use Illuminate\Support\Facades\DB;


class ProductService extends BaseService
{
    protected $productAttr;
    protected $productAttrValue;

    protected $commission_set;

    public function __construct(
        Product $product,
        ProductAttr $productAttr,
        ProductAttrValue $productAttrValue
    )
    {
        $this->model = $product;
        $this->productAttr = $productAttr;
        $this->productAttrValue = $productAttrValue;
        $this->commission_set = config("commission");
    }

    protected function buildQuery(array $where = [], array $field = ['*'],string $order = 'id')
    {
        $result = $this->model
            ->newQuery()
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $keyword = '%' . trim($where['keyword']) . '%';
                    $query->where('nickname', 'LIKE', $keyword)
                        ->orwhere(function($query) use($keyword){
                            $query->where('realname', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('mobile', 'LIKE', $keyword);
                        });
                }
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
                if ($where['status']){
                    $query->where('status', $where['status']);
                }
            });
        if ($where["status"] == 5){
            $result->onlyTrashed();
        }
        return $result;
    }

    public function lists(array $where = []): array
    {

        $result = parent::lists($where);

        $return = array(
            "total"=> $result["total"],
            "list"=> $result["list"]
        );

//        $return["total1"] = $this->model->where("status", 1)->count();
//        $return["total2"] = $this->model->where("status", 2)->count();
        $data = $this->model->newQuery()
            ->selectRaw("
                SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as total1,
                SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as total2
            ")
            ->first();
        $return["total1"] = $data->total1 ?? 0;
        $return["total2"] = $data->total2 ?? 0;

        $return["total3"] = 0;
        $return["total4"] = 0;
        $return["total5"] = $this->model->onlyTrashed()->count();

        return $return;
    }

    public function findById($id = null, array $field = array("*"))
    {
        $result = array();
        $result["categorys"] = app(ProductCategoryService::class)->lists(["status"=> 1]);

        $result["member_levels"] = app(MemberLevelService::class)
            ->buildQuery()
            ->select(["name", "id"])
            ->where("status", 1)
            ->get();
        $result["guarantees"] = app(ProductGuaranteeService::class)
            ->buildQuery()
            ->select(["name", "id"])
            ->where("status", 1)
            ->select(["name", "id"])
            ->get();
        $result["groups"] = app(ProductGroupService::class)
            ->buildQuery()
            ->select(["name", "id"])
            ->where("status", 1)
            ->select(["name", "id"])
            ->get();
        $data = parent::findById($id);

        $result["commission"]["status"] = $this->commission_set["set"]["basic"]["status"];
        $result["commission"]["level"] = $this->commission_set["set"]["basic"]["level"];

        if (empty($data)){
            $data = $this->model;
            // 是否开启分销
            if ($this->commission_set["set"]["basic"]["status"]){
                $commissiondata = array();
                foreach ($result["member_levels"] as $level){
                    $commissiondata[$level->id] = array_fill(1, $this->commission_set["set"]["basic"]["level"], 0);
                }
                $data->commissiondata1 = $data->commissiondata2 = $data->commissiondata3 = $data->commissiondata4 = $commissiondata;
            }

            $data->status = 1;
            $data->sell_price = 0;
            $data->spec_type = 0;
            $data->commission_set = 0;
            $data->group_ids = $data->guarantee_ids = $data->buy_condition_ids = $data->svip_price = $data->show_condition_ids = [];
            $attr = false;
        }else{
            $data->show_condition_ids = $this->model->stringToIntvalToJArr($data->show_condition_ids);
            $data->buy_condition_ids = $this->model->stringToIntvalToJArr($data->buy_condition_ids);
            $data->guarantee_ids = $this->model->stringToIntvalToJArr($data->guarantee_ids);
            $data->group_ids = $this->model->stringToIntvalToJArr($data->group_ids);

            $attr = app(ProductAttrService::class)->buildQuery()->where("product_id", $data->id)->get();

            $data->svip_price = $data->svip_price ?? [];
        }

        if ($attr && $attr->isNotEmpty()){
            $attr_value = app(ProductAttrValueService::class)->buildQuery()->where("product_id", $data["id"])->get()->toArray();
            foreach ($attr_value as &$item){
                if (is_string($item["detail"])){
                    $item["detail"] = json_decode($item["detail"], true);
                }
                if (is_array($item["detail"])){
                    $item = $item + $item["detail"];
                }
            }
            $data->attr = $attr;
            $data->attr_value = $attr_value;
        }else{
            $data->attr = [[ "attr_name"=> "规格","attr_values"=> [["name"=> "默认规格"]]]];
            $data->attr_value = [[
                "规格"=> "默认规格",
                "detail"=> ["规格"=> "默认规格"]
            ]];
        }
        $result["data"] = $data;

        return $result;
    }

    /**
     * @throws GlobalException
     */
    public function create(array $params)
    {
        DB::beginTransaction();
        try {
            $input = $this->model->newQuery()->setFilterFields($params);

            // 是否开启会员价格 并且是单规格
            if ($params["open_svip_price"] && $params["spec_type"] != 1){
                if (!empty($params["svip_price"])){
                    unset($params["svip_price"][0]);
                }
                $input["svip_price"] = $params["svip_price"]?? [];
            }

            $product = $this->model->newQuery()->create($input);
            $productId = $product->id;

            // 如果多规格
            if ($params["spec_type"] == 1){
                $this->addAttr($productId, $params);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    /**
     * @throws GlobalException
     * @throws \Exception
     */
    public function update(array $params)
    {
        DB::beginTransaction();
        try {
            $input = $this->model->setFilterFields($params);
            $primaryKey = $this->model->getKeyName();
            $productId = $input[$primaryKey];
            unset($input[$primaryKey]);

            // 是否开启会员价格 并且是单规格
            if ($params["open_svip_price"] && $params["spec_type"] != 1){
                if (!empty($params["svip_price"])){
                    unset($params["svip_price"][0]);
                }
                $input["svip_price"] = $params["svip_price"]?? [];
            }

            $this->model->find($productId)->update($input);
            // 如果多规格
            if ($params["spec_type"] == 1){
                $this->addAttr($productId, $params);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    /**
     * 添加规格
     * @param $productId
     * @return void
     * @throws \Exception
     */
    protected function addAttr($productId, $input){

        app(ProductAttrService::class)->buildQuery()->where("product_id", $productId)->delete();
        app(ProductAttrValueService::class)->buildQuery()->where("product_id", $productId)->delete();

        // 商品规格
        if (!empty($input["attr"])){
            $attr = [];
            foreach ($input["attr"] as $item){
                $attr[] = array(
                    "product_id"=> $productId,
                    "attr_name"=> $item["attr_name"],
                    "attr_values"=> json_encode($item["attr_values"]),
//                    "created_at"=> date("Y-m-d H:i:s"),
//                    "updated_at"=> date("Y-m-d H:i:s"),
                );
            }
            app(ProductAttrService::class)->create($attr);
//            $this->productAttr->insert($attr);
        }

        if (!empty($input["attr_value"])){
            // 是否开启会员价格
            $open_svip_price = $input["open_svip_price"];

            if ($open_svip_price){
                $member_levels = MemberLevel::where("status", 1)
                    ->select(["name", "id"])
                    ->get();
            }

            $product_arr = [
                "stock"=> 0,
            ];
            foreach ($input["attr_value"] as $key => $item){
                $attr_value_arr = $this->productAttrValue->setFilterFields($item);
                $attr_value_arr["sku"] = implode(" ", array_values($attr_value_arr["detail"]));

                $attr_value_arr["product_id"] = $productId;
                // 会员价格
                if ($open_svip_price){
                    $attr_value_arr["svip_price"] = $this->model->formartSvipPrice($member_levels, $item);
                }
                $product_arr["stock"] += $attr_value_arr["stock"];
//                // 售价
//                if ((!isset($product_arr["sell_price"]) || $attr_value_arr["sell_price"] < $product_arr["sell_price"]) && isset($attr_value_arr["sell_price"])){
//                    $product_arr["sell_price"] = $attr_value_arr["sell_price"];
//                }
//                // 成本价
//                if ((!isset($product_arr["cost_price"]) || $attr_value_arr["cost_price"] > $product_arr["cost_price"]) && isset($attr_value_arr["cost_price"])){
//                    $product_arr["cost_price"] = $attr_value_arr["cost_price"];
//                }
//                // 市场价
//                if ((!isset($product_arr["market_price"]) || $attr_value_arr["market_price"] > $product_arr["market_price"]) && isset($attr_value_arr["market_price"])){
//                    $product_arr["market_price"] = $attr_value_arr["market_price"];
//                }
                // 给主表添加会员价格
                if ($key == count($input["attr_value"]) - 1) {
                    if ($open_svip_price){
                        $product_arr["svip_price"] = $attr_value_arr["svip_price"];
                    }

                    $product_arr["sell_price"] = $attr_value_arr["sell_price"] ?? 0;
                    $product_arr["cost_price"] = $attr_value_arr["cost_price"] ?? 0;
                    $product_arr["market_price"] = $attr_value_arr["market_price"] ?? 0;
                    $product_arr["give_score"] = $attr_value_arr["give_score"] ?? 0;
                }
                app(ProductAttrValueService::class)->create($attr_value_arr);
            }
            $this->model->update($product_arr);
        }
    }
}
