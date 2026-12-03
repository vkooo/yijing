<?php

use App\Models\Setting\SysConfig;
use App\Models\Setting\SysConfigCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Schema;

class MapSettingsTableSeeder extends Seeder
{
    /**
     * 只补充地图配置，不清空、不覆盖已有配置值。
     */
    public function run()
    {
        DB::transaction(function () {
            $systemCategory = $this->upsertCategory([
                'parent_id' => 0,
                'name' => '系统配置',
                'key' => 'system_config',
                'sort' => 0,
                'status' => 1,
            ]);

            // 分类按 sort 倒序展示，确保“地图配置”紧跟在“基础配置”后面。
            SysConfigCategory::withTrashed()
                ->where('key', 'system_config_basic')
                ->update(['sort' => 100]);

            $mapCategory = $this->upsertCategory([
                'parent_id' => $systemCategory->id,
                'name' => '地图配置',
                'key' => 'system_config_map',
                'sort' => 90,
                'status' => 1,
            ]);

            $configs = [
                ['name' => '地图服务商', 'key' => 'system_config_map_provider', 'type' => 12, 'required' => 1, 'value' => 'tencent', 'sort' => 100, 'desc' => '后台地图选址所使用的地图服务', 'options' => 'tencent:腾讯地图'.PHP_EOL.'amap:高德地图'],
                ['name' => '腾讯地图 Key', 'key' => 'system_config_map_tencent_key', 'type' => 1, 'required' => 0, 'value' => '', 'sort' => 90, 'desc' => '选择腾讯地图时使用，请填写腾讯位置服务 Key', 'options' => ''],
                ['name' => '腾讯地图 Referer', 'key' => 'system_config_map_referer', 'type' => 1, 'required' => 0, 'value' => 'vk_referer', 'sort' => 80, 'desc' => '仅腾讯地图选点组件使用，固定填写 vk_referer，无需在控制台单独配置', 'options' => ''],
                ['name' => '高德地图 Key', 'key' => 'system_config_map_amap_key', 'type' => 1, 'required' => 0, 'value' => '', 'sort' => 70, 'desc' => '选择高德地图时使用，请填写 Web 端（JS API）Key', 'options' => ''],
                ['name' => '高德安全密钥', 'key' => 'system_config_map_security_code', 'type' => 10, 'required' => 0, 'value' => '', 'sort' => 60, 'desc' => '仅高德 JS API 2.0 使用：安全密钥（securityJsCode）', 'options' => ''],
            ];

            foreach ($configs as $config) {
                $this->upsertConfig($mapCategory->id, $config);
            }
        });

        // 让新配置立即进入配置缓存；Redis 不可用时不影响数据库增量。
        try {
            Cache::forget('sys_config:synced');
            foreach (SysConfig::query()->whereIn('key', $this->configKeys())->get(['key', 'value']) as $config) {
                Redis::set('sys_config:'.$config->key, $config->value);
            }
        } catch (\Throwable $e) {
            $this->command->warn('地图配置已写入数据库，但配置缓存未刷新：'.$e->getMessage());
        }
    }

    private function upsertCategory(array $attributes): SysConfigCategory
    {
        $category = SysConfigCategory::withTrashed()->where('key', $attributes['key'])->first();

        if ($category) {
            if ($category->trashed()) {
                $category->restore();
            }
            // 更新展示信息，但不改用户已有的其他字段。
            $category->fill([
                'parent_id' => $attributes['parent_id'],
                'name' => $attributes['name'],
                'status' => 1,
                'sort' => $attributes['sort'],
            ]);
        } else {
            $category = new SysConfigCategory($attributes);
        }

        if (Schema::hasColumn('sys_config_category', 'is_system')) {
            $category->is_system = 1;
        }
        $category->save();

        return $category;
    }

    private function upsertConfig(int $categoryId, array $attributes): SysConfig
    {
        $config = SysConfig::withTrashed()->where('key', $attributes['key'])->first();

        if ($config) {
            if ($config->trashed()) {
                $config->restore();
            }
            $value = $config->value;
            $config->fill(\Illuminate\Support\Arr::except($attributes, ['value']));
            $config->value = $value;
        } else {
            $config = new SysConfig($attributes);
        }

        $config->category_id = $categoryId;
        $config->status = 1;
        if (Schema::hasColumn('sys_config', 'is_system')) {
            $config->is_system = 1;
        }
        $config->save();

        return $config;
    }

    private function configKeys(): array
    {
        return [
            'system_config_map_provider',
            'system_config_map_tencent_key',
            'system_config_map_referer',
            'system_config_map_amap_key',
            'system_config_map_security_code',
        ];
    }
}
