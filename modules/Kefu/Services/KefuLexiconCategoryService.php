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

namespace Modules\Kefu\Services;

use App\Services\BaseService;
use Closure;
use FormBuilder\Factory\Elm;
use Modules\Kefu\Models\KefuLexiconCategory;

class KefuLexiconCategoryService extends BaseService
{

    public function __construct(KefuLexiconCategory $model)
    {
        $this->model = $model;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('kefuLexiconCategoryUpdate', ['id' => $id])
            : safe_route('kefuLexiconCategoryCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑客服词库分类' : '新增客服词库分类');
        $form->setMethod($method);

        $rules = [
            Elm::input("name", "标题", $data->name)->required("请填写标题")->placeholder('请填写标题'),
            Elm::input("sort", "排序", $data->sort ?? 0)->type("number")->placeholder('请输入排序'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    /**
     * 获取分类下拉选项
     *
     * @param Closure|null $queryCallback
     * @return array
     */
    public function getCategoryOptions(Closure $queryCallback = null): array
    {
        return $this->model->getCategoryOptions($queryCallback);
    }
}
