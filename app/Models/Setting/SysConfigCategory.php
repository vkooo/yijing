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

namespace App\Models\Setting;
use App\Models\BaseModel;
use Closure;
use Illuminate\Database\Eloquent\SoftDeletes;

class SysConfigCategory extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'sys_config_category';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $fillable = [
        'parent_id', 'name', 'key', 'desc', 'sort', 'status', 'is_system', 'create_id'
    ];

    protected function getParentKeyName(): string
    {
        return 'parent_id';
    }

    /**
     * 获取分类下拉选项
     *
     * @param Closure|null $queryCallback
     * @return array
     */
    public function getCategoryOptions(Closure $queryCallback = null): array
    {
        $query = self::where('status', 1)
            ->orderBy('sort', 'desc')
            ->select(['id as value', 'name as label', "parent_id"]);
            // 应用额外的查询条件
        if ($queryCallback) {
            $query->where($queryCallback);
        }
        return $query->get()
            ->prepend(['value' => 0, 'label' => '顶级分类'])
            ->toArray();
    }
}
