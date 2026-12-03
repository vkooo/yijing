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

namespace App\Services\System;

use App\ElmForm\BaseFormComponent;
use App\ElmForm\VkAddressPicker;
use App\ElmForm\VkPicturePreview;
use App\ElmForm\VkQuillEditor;
use App\ElmForm\VkUploadFile;
use App\Exceptions\GlobalException;
use App\Models\Setting\SysConfig;
use App\Models\Setting\SysConfigCategory;
use App\Services\BaseService;
use Cache;
use FormBuilder\Exception\FormBuilderException;
use FormBuilder\Factory\Elm;
use Illuminate\Support\Facades\Redis;
use Log;
use Psr\SimpleCache\InvalidArgumentException;

class SystemConfigService extends BaseService
{
    const CONFIG_KEY_PREFIX = 'sys_config:';
    const SYNC_FLAG_TTL = 3600; // 1小时

    public function __construct(SysConfig $config)
    {
        $this->model = $config;
    }

    protected function buildQuery(array $where = [], array $field = ["sys_config_category.name as category_name", "sys_config_category.id", "sys_config.*"], string $order = "sys_config.sort")
    {
        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $query->whereBetween('sys_config.created_at', $where['date']);
                }
                if (!empty($where['category_id'])){
                    $categoryIds = $this->getCategoryAndDescendantIds((int) $where['category_id']);
                    $query->whereIn('sys_config.category_id', $categoryIds);
                }
                if (!empty($where['name'])){
                    $query->where('sys_config.name', 'LIKE', '%' . trim($where['name']) . '%');
                }
                if (!empty($where['key'])){
                    $query->where('sys_config.key', 'LIKE', '%' . trim($where['key']) . '%');
                }
                if (!empty($where['keyword'])){
                    $keyword = trim($where['keyword']);
                    $query->where(function ($query) use ($keyword) {
                        $query->where('sys_config.name', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('sys_config.key', 'LIKE', '%' . $keyword . '%');
                    });
                }
            })
            ->leftJoin("sys_config_category", "sys_config_category.id", "=", "sys_config.category_id")
            ->orderByDesc($order)
            ->orderBy("sys_config.id", "desc");
    }

    protected function getCategoryAndDescendantIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $pending = [$categoryId];

        while (!empty($pending)) {
            $children = SysConfigCategory::query()
                ->whereIn('parent_id', $pending)
                ->pluck('id')
                ->map(function ($id) { return (int) $id; })
                ->all();
            $children = array_values(array_diff($children, $ids));
            $ids = array_merge($ids, $children);
            $pending = $children;
        }

        return $ids;
    }

    public function delete($ids)
    {
        $ids = is_array($ids) ? $ids : explode(',', (string) $ids);
        if ($this->model->newQuery()->whereIn('id', $ids)->where('is_system', 1)->exists()) {
            throw new GlobalException('系统固定配置不能删除');
        }
        return parent::delete($ids);
    }

    /**
     * 获取列表
     * @param array $where
     * @return array
     */
    public function lists(array $where = array()): array
    {
        $result = parent::lists($where);
        foreach ($result["list"] as &$item){
            if ($item['category_id']){
                $arr = [];
                $category = app(SystemConfigCategoryService::class)->findById($item['category_id']);
                if ($category){
                    $ancestors = $category->getAncestors();
                    foreach ($ancestors as $ancestor){
                        $arr[] = $ancestor->name;
                    }
                    $arr[] = $item->category_name;
                    $item['category_name'] = implode("-", $arr);
                }
            }
        }
        return $result;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('systemSysConfigUpdate', ['id' => $id])
            : safe_route('systemSysConfigCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑配置' : '新增配置');
        $form->setMethod($method);

        $category = array_slice(app(SystemConfigCategoryService::class)->getCategoryOptions(), 1);
        $options = get_trees($category, "value", "parent_id");

        if($isEdit){
            try {
                $category_ids = SysConfigCategory::find($data->category_id)->getAncestorIds();
            }catch (\Throwable $e){
                $category_ids = [];
            }
            $category_ids[] = intval($data->category_id);
        }else{
            $category_ids = [];
        }
        $ossEnabled = $this->isAttachmentOssEnabled();
        $typeRule = Elm::select("type", '所属类型：', (int) ($isEdit ? $data->type : 1))
            ->options(function () {
                return $this->geTypes();
            })
            ->requiredNum("请选择类型")
            ->placeholder('请选择所属类型')
            ->control([
                [
                    'value' => 8,
                    'rule' => $ossEnabled ? [
                        Elm::switches(
                            'use_oss',
                            '是否上传 OSS：',
                            $isEdit ? (string) ($data->use_oss ?? 0) : '0'
                        )
                            ->prop('desc', '开启后该文件配置使用 OSS 上传；关闭则上传到本地。'),
                    ] : [],
                ],
            ]);

        $rules = [
            Elm::cascader("category_id", "所属分类", $category_ids)
                ->props(['props' => ['checkStrictly' => true, 'emitPath' => false]])
                ->placeholder('请选择所属分类')
                ->options($options),
            Elm::input("name", "配置名称", $data->name)->required("请填写配置名称")->placeholder('请填写配置名称'),
            Elm::input("key", "配置key", $data->key)->required("请填写配置key")->placeholder('请填写配置key'),
            $typeRule,

            $this->buildOptionsRule($data->options ?? ''),

            Elm::input("desc", "配置描述", $data->desc)->type("textarea")->placeholder('请填写配置描述'),
            Elm::input("sort", "排序", $data->sort ?? 0)->type("number")->placeholder('请输入排序'),

            Elm::switches('required', '是否必选：', $isEdit? "{$data->required}": "0"),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    public function create(array $params)
    {
        $params = $this->normalizeConfigParams($params);
        return parent::create($params);
    }

    public function update(array $params)
    {
        if (is_array($params["category_id"])){
            $params["category_id"] = end($params["category_id"]) ?? 0;
        }
        $params = $this->normalizeConfigParams($params);
        parent::update($params);
    }

    protected function normalizeConfigParams(array $params): array
    {
        $params['use_oss'] = (int) ($params['type'] ?? 0) === 8 && $this->isAttachmentOssEnabled()
            ? (int) ($params['use_oss'] ?? 0)
            : 0;

        if (isset($params['options']) && is_array($params['options'])) {
            $params['options'] = $this->serializeConfigOptions($params['options']);
        }
        return $params;
    }

    protected function isAttachmentOssEnabled(): bool
    {
        return (int) vk_config('attachment_config_method') === 2;
    }

    protected function buildOptionsRule($options): \FormBuilder\UI\Elm\Components\Group
    {
        return Elm::group("options", "选择项", $this->parseConfigOptions($options))
            ->rules([
                Elm::input("value", "值/字段名")
                    ->placeholder('请填写值/字段名')
                    ->prop("desc",'如：1、vk_key、key')
                    ->required("请填写值/字段名"),
                Elm::input("label", "标题")
                    ->placeholder('请填写标题')
                    ->prop("desc", "如：启用、标题、2小时折扣")
                    ->required("请填写标题"),
                Elm::input("desc", "说明")
                    ->prop("desc", "选填，用于分组字段描述")
            ])
            ->info("单选/多选/下拉：值=提交值，标题=显示文案；分组：值/字段名=子字段名，标题=子字段标题，说明=字段描述。保存后会自动转为每行“值:标题:说明”的旧格式。");
    }

    protected function serializeConfigOptions(array $options): string
    {
        $rows = [];
        foreach ($options as $option) {
            if (!is_array($option)) {
                continue;
            }

            $value = trim((string)($option['value'] ?? ''));
            $label = trim((string)($option['label'] ?? ''));
            $desc = trim((string)($option['desc'] ?? ''));

            if ($value === '' && $label === '' && $desc === '') {
                continue;
            }

            $row = [$value, $label];
            if ($desc !== '') {
                $row[] = $desc;
            }
            $rows[] = implode(':', $row);
        }
        return implode(PHP_EOL, $rows);
    }

    protected function parseConfigOptions($options): array
    {
        if (is_array($options)) {
            return array_values(array_filter(array_map(function ($option) {
                if (!is_array($option)) {
                    return null;
                }
                return [
                    'value' => trim((string)($option['value'] ?? '')),
                    'label' => trim((string)($option['label'] ?? '')),
                    'desc' => trim((string)($option['desc'] ?? '')),
                ];
            }, $options)));
        }

        if (!is_string($options) || trim($options) === '') {
            return [];
        }

        $jsonOptions = json_decode($options, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($jsonOptions)) {
            return $this->parseConfigOptions($jsonOptions);
        }

        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', $options) as $option) {
            $option = trim($option);
            if ($option === '') {
                continue;
            }

            $ex = array_map('trim', explode(':', $option, 3));
            $rows[] = [
                'value' => $ex[0] ?? '',
                'label' => $ex[1] ?? '',
                'desc' => $ex[2] ?? '',
            ];
        }
        return $rows;
    }

    /**
     * 获取类型
     *
     * @return array
     */
    public function geTypes(): array
    {
        return $this->model->geTypes();
    }

    /**
     * 获取配置
     * @param $key
     * @param $params
     * @return array
     * @throws GlobalException
     * @throws FormBuilderException
     */
    public function getConfig($key, $params): array
    {
        $tab_key = $params['tab_key'] ?? 0;

        $categoryMake = app(SystemConfigCategoryService::class);
        $one = $categoryMake->getOne([
            "key" => $key,
        ]);

        if (empty($one)) throw new GlobalException('配置分类不存在');

        if ($categoryMake->exists(["parent_id"=> $one->id])){
            $children = [];
            $childKey = null;
            $tabs = $categoryMake->getTabs($one->id, $tab_key)->each(function ($item) use (&$children, $tab_key, &$childKey){
                if ($item["key"] === $tab_key){
                    $childKey = $item["key"];
                }
                $_children = $this->cidByFormRule($item['id']);
                $children[] = [
                    'type' => 'el-tab-pane',
                    'props' => [
                        'label' => $item['name'],
                        'name' => $item['key']
                    ],
                    'children' => $_children,
                ];
            });
            $rule = [
                'type' => 'el-tabs',
                'native' => true,
                'props' => [
                    'value' => $childKey ?: $tabs[0]['key'] ?? ''
                ],
                'children' => $children
            ];
            $rule = [$rule];
        } else{
            $rule = $this->cidByFormRule($one->id);
        }
        $url = safe_route('systemSysConfigUpdateFrom');

        $form = Elm::createForm($url);
        $form->setRule($rule);
        $form = form_to_build($form);
//var_dump($form);die;
        return $form;
    }

    public function updateConfig($params)
    {
        $keys = array_keys($params);
        $configs = $this->model
            ->newQuery()
            ->whereIn('key', $keys)
            ->get()
            ->keyBy('key');
        foreach ($params as $key => $value) {
            if (isset($configs[$key])) {
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                $configs[$key]->update(['value' => $value]);

                // 更新某个配置项的值，同时更新 Redis
                Redis::set(self::CONFIG_KEY_PREFIX . $key, $value);
            }
        }

        if (!empty($params['system_config_basic_appurl'])) {
            modifyEnv(['APP_URL' => $params['system_config_basic_appurl']]);
            config(['app.url' => $params['system_config_basic_appurl']]);
        }

    }

    /**
     * 根据表单规则获取配置ID
     *
     * 本函数主要用于根据给定的系统配置分类和商家ID，通过特定的逻辑
     * 获取相应的配置ID。此过程涉及查询配置数据库并根据条件组装返回的数据。
     *
     * @param int $category_id 系统配置分类对象，包含配置分类ID
     * @return mixed 返回根据表单规则处理后的配置数据
     * @throws FormBuilderException
     */
    public function cidByFormRule(int $category_id)
    {
        $rules = [];
        $form = Elm::createForm();

        $configs = $this->model->newQuery()->where(["category_id" => $category_id])->orderByDesc("sort")->get();
        foreach ($configs as $item){
            $component = $this->getComponent($item);
            $rules[] = $component;
        };

        $format = $form->setRule($rules)->formRule();
        return $format;
    }

    /**
     * 根据配置信息获取组件实例
     *
     * 该方法根据传入的配置信息和商家ID，动态生成并返回相应的组件实例。
     * 支持的组件类型包括图片、图片组、文件上传、下拉选择、复选框、单选框、开关等。
     * 对于不同的组件类型，会根据配置规则设置相应的属性和选项。
     *
     * @param $config // 配置信息，包含组件的类型、键、名及其他配置项
     * @return Elm 组件实例
     */
    public function getComponent($config)
    {
        // 根据配置的类型动态处理
        if ($config['type_attr'] === "image") {
            // 创建图片组件，设置图片地址和一些属性
            $component = (new VkPicturePreview($config['key'], $config['name']))
                ->setValue($config['value'])
                ->setProps([
                    'desc' => $config['desc'] ?? '',
                ]);
        } else if ($config['type_attr'] === "file"){
            // 创建文件上传组件，设置上传地址和头部令牌
            $component = (new VkUploadFile($config['key'], $config['name']))
                ->setValue($config['value'])
                ->setUseOss(
                    (int)($config['use_oss'] ?? 0) === 1
                    && $this->isAttachmentOssEnabled()
                )
                ->setProps([
                    'desc' => $config['desc'] ?? '',
                ]);
        } else if ($config['type_attr'] === "editor"){
            // 创建富文本组件
            $component = (new VkQuillEditor($config['key'], $config['name']))
                ->setValue($config['value'])
                ->setProps([
                    'desc' => $config['desc'] ?? '',
                ]);
        } else if ($config['type_attr'] === "location") {
            $value = $config['value'] ?? null;
            if (is_string($value) && $value !== '') {
                $decoded = json_decode($value, true);
                $value = json_last_error() === JSON_ERROR_NONE && is_array($decoded)
                    ? $decoded
                    : null;
            }

            $component = (new VkAddressPicker($config['key'], $config['name']))
                ->setValue(is_array($value) ? $value : null)
                ->setProps([
                    'placeholder' => '请在地图中选择地址',
                    'pickerTitle' => '选择地址',
                    'privacyTip' => '搜索或移动地图后，请点击具体地址条目；选中后会自动返回配置表单。',
                ]);

        } else if ($config['type_attr'] === "group"){
            $options = $this->parseConfigOptions($config['options']);
            $rules = [];
            $values = [];
            if(!empty($config["value"]) && is_string($config["value"])){
                $values = json_decode($config["value"], true);
            }

            $group = Elm::group($config['key'], $config['name'], $values);

            if (is_array($config["value"])){
                foreach ($config["value"] as $item){
                    $input = [];
                    foreach ($options as $option){
                        $componentInput = Elm::input($option['value'], $option['label']);
                        if (!empty($option['desc'])){
                            $componentInput->prop("desc", $option['desc']);
                        }
                        $input[] = $componentInput;
                    }
                    $rules[] = $input;
                }
            }else{
                foreach ($options as $option){
                    $componentInput = Elm::input($option['value'], $option['label']);
                    if (!empty($option['desc'])){
                        $componentInput->prop("desc", $option['desc']);
                    }
                    $rules[] = $componentInput;
                }
            }

            $component = $group->rules($rules);

        } else if (in_array($config['type_attr'], ["checkbox", "select", "radio"])) {
            // 处理下拉选择和复选框，根据配置规则生成选项
            $options = array_map(function ($val) {
                return [
                    'value' => $val['value'],
                    'label' => $val['label'],
                ];
            }, $this->parseConfigOptions($config['options']));
            if ($config['type_attr'] == "checkbox"){
                if (empty($config["value"])){
                    $config["value"] = [];
                }
                if (is_string($config["value"])){
                    $config["value"] = json_decode($config["value"], true);
                }
            }
            $component = Elm::{$config['type_attr']}($config['key'], $config['name'], $config["value"])->options($options);
            $component->prop("desc", $config['desc']);
        } else {
            $component = Elm::{$config['type_attr']}($config['key'], $config['name'], $config["value"]);
            $component->prop("desc", $config['desc']);
        }


        // 设置组件的必填属性
        if ((int)($config['required'] ?? 0) === 1) {
            if ($component instanceof BaseFormComponent) {
                $message = $config['type_attr'] === 'location'
                    ? '请在地图中选择地址'
                    : $config['name'];
                $component->setRequired($message);
            } else {
                $component->required();
            }
        }

        return $component;
    }

    /**
     * 读取配置项，支持单个或多个 key
     *
     * @param array $names
     * @return array|mixed|string
     * @throws GlobalException|InvalidArgumentException
     */
    public function getConfigValues(array $names)
    {
        // 判断是否需要同步数据库到 Redis（用 configFlag 标识）
        $syncFlag = self::CONFIG_KEY_PREFIX . 'synced';
        if (!Cache::has($syncFlag)) {
            $this->syncConfig();
            Cache::put($syncFlag, time(), self::SYNC_FLAG_TTL);
        }

        // 构造 Redis keys
        $keys = [];
        foreach ($names as $key) {
            $keys[] = self::CONFIG_KEY_PREFIX . $key;
        }
        // 从 Redis 批量获取
        $values = Redis::mGet($keys);
        // 如果是单个
        if (count($names) === 1) {
            $value = $values[0];
            if (is_string($value) && is_json($value)) {
                return json_decode($value, true);
            }
            return $value;
        }

        // 多个，组装数组
        $result = [];
        foreach ($names as $i => $key) {
            $val = isset($values[$i]) && $values[$i] !== false ? $values[$i] : '';
            $result[$key] = is_json($val) ? json_decode($val, true) : $val;
        }

        return $result;
    }

    /**
     * 将数据库配置同步到 Redis
     * @throws GlobalException
     */
    protected function syncConfig()
    {
        try {
            // 查询所有配置项（你可以改成自己的模型）
            $list = $this->model->newQuery()->select(['value', "key"])->get();
            $set = [];
            foreach ($list as $item) {
                $set[self::CONFIG_KEY_PREFIX . $item['key']] = $item['value'];
            }

            // 添加标志位
            $set[self::CONFIG_KEY_PREFIX . 'configFlag'] = time();
            // 一次性写入 Redis
            Redis::mSet($set);
        } catch (\Exception $e) {
            Log::error('同步配置到缓存失败: ' . $e->getMessage());
            throw new GlobalException('配置系统暂时不可用');
        }
    }

}
