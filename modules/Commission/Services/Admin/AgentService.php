<?php
namespace Modules\Commission\Services\Admin;


use App\Models\Member\Member;
use Modules\Commission\Exceptions\CommissionException;
use App\Services\BaseService;

class AgentService extends BaseService
{
    public function __construct(Member $member)
    {
        $this->model = $member;
    }

    protected function buildQuery(array $where = [], array $field = ["kefu_lexicon_category.name as category_name", "kefu_lexicon_category.id", "kefu_lexicon.*"], string $order = "kefu_lexicon.id")
    {
        return $this->model
            ->select($field)
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $query->whereBetween('kefu_lexicon.created_at', $where['date']);
                }
                if (!empty($where['category_id'])){
                    $query->where('kefu_lexicon_category.id', $where['category_id']);
                }
            })
            ->leftJoin("kefu_lexicon_category", "kefu_lexicon_category.id", "=", "kefu_lexicon.category_id")
            ->orderByDesc($order);
    }

    public function lists(array $where = []): array
    {
        $result = $this->model
            ->select(["member.*", "commission_level.name as commission_level_name"])
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $keyword = trim($where['keyword']);
                    $query->where('member.nickname', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('member.realname', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('member.mobile', 'LIKE', '%' . $keyword . '%');
                }
            })
            ->where(function($query) use ($where){
                if (!empty($where['status'])){
                    $query->where('member.status', ($where['status']));
                }
                if (!empty($where['date'])){
                    $query->whereBetween('member.created_at', $where['date']);
                }
            })
            ->leftJoin("commission_level", "member.agent_level_id" , "=", "commission_level.id")
            ->with(["agent"=> function($query){
                $query->select(["id", "nickname", "realname", "mobile"]);
            }])
            ->where(function ($query) use ($where){
                if ($where["level_id"]){
                    $query->where("commission_level.id", $where["level_id"]);
                }
                if (is_numeric($where["is_agent"])){
                    $query->where("member.is_agent", $where["is_agent"]);
                }
            });
        $total = $result->count();
        $result = pageOffset($result);
        $result->orderByDesc("member.id");
        $list = $result->get();

        return array("total"=> $total, "list"=> $list);
    }
}
