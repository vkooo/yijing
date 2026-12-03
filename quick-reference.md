# Zuhao 项目快速调用手册

> 常用命令、配置读取、后台表单联动和项目片段速查。

更新时间：2026-10-12

## 目录

- [Laravel Modules](#laravel-modules)
- [FFmpeg 安装教程](插件/ffmpeg-install-guide.md)
- [路由免鉴权](#路由免鉴权)
- [系统配置获取](#系统配置获取)
- [地图配置与门店选址](#地图配置与门店选址)
- [客服与 WebSocket 服务](#客服与-websocket-服务)
- [分类祖级获取](#分类祖级获取)
- [后台弹窗表单动态下拉](#后台弹窗表单动态下拉)
- [游戏资产类型下拉接口](#游戏资产类型下拉接口)

## Laravel Modules

官方文档：

https://laravelmodules.com/docs/v5/compiling-assets

### 常用命令

```bash
php artisan module:make Blog
php artisan module:make-migration create_posts_table Blog
php artisan migrate
php artisan db:seed
php artisan module:migrate Kefu
composer dump-autoload
```

### 常用位置

| 用途 | 路径 |
| --- | --- |
| 模块配置 | `/modules/Blog/Config/config.php` |
| 模块路由 | `/modules/Blog/Providers/RouteServiceProvider.php` |
| 模块服务 | `/modules/Blog/Providers/ArticleServiceProvider.php` |

注意：如果模块服务里需要导入 `Config`，检查对应 `ServiceProvider` 的 `Config` 引入位置。

## 路由免鉴权

在路由 action 中加入 `noNeedAuth` 即可跳过鉴权。

```php
Route::get('get/{name}/{key?}', [
    'uses' => 'SettingController@get',
    'noNeedAuth' => true,
]);
```

## 系统配置获取

### `vk_sys_config`

用途：读取系统安全配置，底层读取 `sys_safe_config.data`。

定义位置：`helpers/functions.php`

```php
$value = vk_sys_config('site_name');
$value = vk_sys_config('finance:withdraw_fee');
```

说明：

| 写法 | 说明 |
| --- | --- |
| `vk_sys_config('site_name')` | 读取 `config('sys_safe_config.data.site_name')` |
| `vk_sys_config('finance:withdraw_fee')` | 带冒号时走分组 `data` 结构 |

### `vk_config`

用途：读取后台系统配置项，走 `SystemConfigService`，支持单个或多个 key。

```php
$siteName = vk_config('site_name');

$config = vk_config('site_name', 'site_url', 'admin_email');

$config = vk_config(['site_name', 'site_url']);

$ratio = vk_config('finance_config_score_to_money_ratio');

$config = vk_config(
    'publish_config_rent_deposit',
    'publish_config_rent_multi_hour_discount'
);
```

## 地图配置与门店选址

地图服务商由后台“系统配置 → 地图配置”统一维护，可选择腾讯地图或高德地图。

### 增量安装地图配置

已有系统数据时，不要重新运行 `SettingsTableSeeder`，它会清空配置表。只运行地图增量 Seeder：

```bash
composer dump-autoload -o
php artisan db:seed --class=MapSettingsTableSeeder
```

该 Seeder 可以重复执行，不会覆盖已经填写的配置值。

| 配置 Key | 说明 |
| --- | --- |
| `system_config_map_provider` | 地图服务商：`tencent` 或 `amap` |
| `system_config_map_tencent_key` | 腾讯位置服务 Key |
| `system_config_map_referer` | 腾讯选点组件的应用标识，固定使用 `vk_referer`；无需在腾讯控制台单独配置 |
| `system_config_map_amap_key` | 高德 Web 端（JS API）Key |
| `system_config_map_security_code` | 高德 JS API 2.0 安全密钥 |

### 后台门店选址组件

```php
use App\ElmForm\VkAddressPicker;

(new VkAddressPicker('location', '门店选址'))
    ->setValue(isset($data->latitude, $data->longitude) ? [
        'address' => (string)$data->address,
        'latitude' => (float)$data->latitude,
        'longitude' => (float)$data->longitude,
    ] : null)
    ->setRequired('请在地图中选择门店地址');
```

`VkAddressPicker` 会在组件内部调用 `MapUtil::pickerProps()`，自动传入当前地图服务商、Key、腾讯 Referer 和高德安全密钥，业务代码不需要再手动设置地图 Props 和对象校验规则。

### 单独读取地图配置

```php
use App\Utils\MapUtil;

$provider = MapUtil::provider();     // tencent 或 amap
$key = MapUtil::key();               // 当前服务商的 Key
$tencentKey = MapUtil::tencentKey();
$amapKey = MapUtil::amapKey();
$referer = MapUtil::referer();
$securityCode = MapUtil::securityCode();
```

修改 `VkAddressPicker` 前端源码后，需要重新构建并部署管理后台：

```bash
cd template/init-admin
npm install
npm run build:prod
```

## 客服与 WebSocket 服务

客服使用主程序的公共 WebSocket 服务，通过 `kefu` 频道分发消息。项目中实际的 Artisan 命令是 `socket-worker:server`。

### 启动 WebSocket 服务

前台调试启动：

```bash
php artisan socket-worker:server start
```

线上守护进程启动：

```bash
php artisan socket-worker:server start --daemon
```

常用管理命令：

```bash
php artisan socket-worker:server status
php artisan socket-worker:server restart --daemon
php artisan socket-worker:server reload
php artisan socket-worker:server stop
```

默认端口：

| 配置 | 默认值 | 用途 |
| --- | --- | --- |
| `SOCKET_SERVER_NAME` | `Socket` | 进程服务标识，同机多套系统必须不同 |
| `SOCKET_PORT` | `9502` | WebSocket 对外连接端口 |
| `SOCKET_REGISTER_PORT` | `9501` | Register 内部通信端口，不对公网开放 |
| `SOCKET_START_PORT` | `9000` | Gateway 内部通信起始端口，不对公网开放 |
| `SOCKET_INTRANET_IP` | `127.0.0.1` | 单服务器内部通信地址 |
| `SOCKET_PROCESS_COUNT` | `2` | Gateway 和 BusinessWorker 进程数 |
| `SOCKET_MAX_MESSAGE_BYTES` | `1048576` | 客户端单条消息最大字节数 |

客户端心跳会携带 JWT。服务端只使用 Token 内签名过的 `role` 和 `sub` 生成 UID，不会信任前端单独上送的会员 ID 或客服 ID。修改 Socket 鉴权或 `config/socket.php` 后，需要重启 WebSocket 守护进程：

```bash
php artisan socket-worker:server restart --daemon
```

线上使用 `/wss` 时，Nginx 需要代理到 WebSocket 服务：

```nginx
location /wss {
    proxy_pass http://127.0.0.1:9502;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "Upgrade";
    proxy_set_header Host $host;
    proxy_read_timeout 300s;
}
```

### 启动客服前端

```bash
cd template/kefu
npm install
npm run dev
```

客服前端开发端口固定为 `9529`，访问地址：

```text
http://localhost:9529
```

### WebSocket 地址配置

WebSocket 地址通过 `VUE_APP_WS_URL` 配置，不要直接写死在 `src/utils/ws.js` 中。

开发环境 `template/kefu/.env.development`：

```env
VUE_APP_WS_URL='wss://vk.vk4.cn/wss'
```

生产环境 `template/kefu/.env.production`：

```env
VUE_APP_WS_URL='/wss'
```

测试环境 `template/kefu/.env.staging`：

```env
VUE_APP_WS_URL='/wss'
```

使用相对地址 `/wss` 时，客服前端会根据当前网页自动生成 WebSocket 地址：

| 当前网页 | WebSocket 地址 |
| --- | --- |
| `http://example.com` | `ws://example.com/wss` |
| `https://example.com` | `wss://example.com/wss` |

Vue CLI 的 `VUE_APP_*` 环境变量会在构建时写入前端产物，并不是线上运行时读取服务器上的 `.env`。修改 `.env.production` 后必须重新打包：

```bash
cd template/kefu
npm run build:prod
```

如果线上 WebSocket 使用独立域名，在 `.env.production` 中填写完整地址：

```env
VUE_APP_WS_URL='wss://ws.example.com/wss'
```

## 分类祖级获取

```php
Category::find($data->id)->getAncestorIds();

Category::find($data->id)->getAncestors();
```

| 方法 | 返回 |
| --- | --- |
| `getAncestorIds()` | 所有上级 ID |
| `getAncestors()` | 所有上级模型 |

## 后台弹窗表单动态下拉

适用于后台 `form-create` 弹窗里，`select` 的 `options` 需要根据其他字段实时刷新的情况。

前端支持位置：

```text
init-zuhao/src/components/VkModalForm/dialog-form.vue
```

### 资产类型动态下拉

```php
Elm::select('asset_type_id', '资产类型', (int) ($data->asset_type_id ?? 0))
    ->options($this->getAssetTypeOptions((int) ($data->game_id ?? 0), (int) ($data->scene ?? 0)))
    ->props(['remoteOptions' => $this->buildAssetTypeRemoteOptions('field_source', 3)])
    ->filterable(true)
    ->placeholder('请选择资产类型')
    ->requiredNum();
```

### `remoteOptions` 常用配置

```php
[
    'url' => 'game/asset_type/selectList',
    'dependsOn' => ['game_id', 'scene'],
    'params' => ['status' => 1],
    'dependsValueMap' => [
        'scene' => [
            0 => 0,
            1 => 'rent',
            2 => 'sell',
        ],
    ],
    'labelFields' => ['name'],
    'valueField' => 'id',
    'activeWhen' => [
        ['field' => 'field_source', 'value' => 3],
    ],
]
```

| 字段 | 作用 |
| --- | --- |
| `url` | 请求下拉数据的接口 |
| `dependsOn` | 监听字段，字段变化时重新请求 |
| `params` | 固定请求参数 |
| `dependsValueMap` | 把表单值转换成接口需要的值 |
| `labelFields` | 返回数据里用于拼接 `label` 的字段 |
| `valueField` | 返回数据里作为 `value` 的字段 |
| `activeWhen` | 满足条件时才启用远程下拉 |

筛选分组里使用资产类型数量时：

```php
->props(['remoteOptions' => $this->buildAssetTypeRemoteOptions('filter_source', 2)])
```

## 游戏资产类型下拉接口

| 项目 | 内容 |
| --- | --- |
| 接口 | `GET game/asset_type/selectList` |
| 路由位置 | `routes/admin/game.php` |
| 参数 | `game_id` 所属游戏 ID，`scene` 可传 `0` / `rent` / `sell`，`status` 传 `1` |
