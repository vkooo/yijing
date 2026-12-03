<?php

use App\Exceptions\GlobalException;
use App\Models\Common\Area;
use App\Models\Common\City;
use App\Models\Common\Province;
use App\Models\Common\Street;
use App\Models\Game\Game;
use App\Services\System\SystemConfigService;
use Carbon\Carbon;
use GatewayWorker\Lib\Gateway;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Exceptions\JWTException;

if (!function_exists('socket_register_address') ) {
    /**
     * 获取公共 WebSocket Register 地址。
     *
     * @return string
     */
    function socket_register_address(): string
    {
        return config('socket.intranet_ip', '127.0.0.1') . ':' . config('socket.register_port', 9501);
    }
}

if (!function_exists('socket_set_register_address') ) {
    /**
     * 设置公共 WebSocket Register 地址。
     *
     * @return void
     */
    function socket_set_register_address()
    {
        Gateway::$registerAddress = socket_register_address();
    }
}

if (!function_exists('socket_is_open') ) {
    /**
     * 公共 WebSocket 服务是否已启动。
     *
     * @return bool
     * @throws GlobalException
     */
    function socket_is_open(): bool
    {
        try {
            $socket = @fsockopen(
                config('socket.intranet_ip', '127.0.0.1'),
                config('socket.port', 9502),
                $errno,
                $errstr,
                1
            );

            if ($socket) {
                fclose($socket);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            throw new GlobalException(
                'WebSocket服务检测失败: ' . $e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }
}

if (!function_exists('socket_is_online') ) {
    /**
     * 指定 uid 是否在线。
     *
     * @param string|int $uid 用户唯一标识，例如 member:1、kefu:1。
     * @return bool
     */
    function socket_is_online($uid): bool
    {
        try {
            socket_set_register_address();

            return Gateway::isUidOnline($uid) == 1;
        } catch (\Throwable $e) {
            logger()->error("检查用户在线状态失败", [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }
}

if (!function_exists('socket_get_client_ids_by_uid') ) {
    /**
     * 根据 uid 获取 client_id 列表。
     *
     * @param string|int $uid 用户唯一标识，例如 member:1、kefu:1。
     * @return array
     */
    function socket_get_client_ids_by_uid($uid): array
    {
        try {
            socket_set_register_address();

            return Gateway::getClientIdByUid($uid) ?: [];
        } catch (\Throwable $e) {
            logger()->error("获取用户客户端ID失败", [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);

            return [];
        }
    }
}

if (!function_exists('socket_send_to_uid') ) {
    /**
     * 根据 uid 推送消息。
     *
     * @param string|int $uid 用户唯一标识，例如 member:1、kefu:1。
     * @param mixed $data 推送数据。
     * @return void
     */
    function socket_send_to_uid($uid, $data)
    {
        try {
            socket_set_register_address();
            Gateway::sendToUid($uid, base64_encode(json_encode($data)));
        } catch (\Throwable $e) {
            logger()->error("给用户推送消息失败", [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);
        }
    }
}

if (!function_exists('socket_send_to_client_by_uid') ) {
    /**
     * 根据 uid 获取 client_id，并逐个客户端推送消息。
     *
     * @param string|int $uid 用户唯一标识，例如 member:1、kefu:1。
     * @param mixed $data 推送数据。
     * @return void
     */
    function socket_send_to_client_by_uid($uid, $data)
    {
        try {
            socket_set_register_address();

            $clientIds = socket_get_client_ids_by_uid($uid);

            foreach ($clientIds as $clientId){
                Gateway::sendToClient($clientId, base64_encode(json_encode($data)));
            }
        } catch (\Throwable $e) {
            logger()->error("给客户端推送消息失败", [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);
        }
    }
}

if (!function_exists('get_client_ip')) {
    /**
     * 获取客户端IP地址
     * @return mixed 返回IP
     * @author 喂喂喂
     */
    function get_client_ip()
    {
        //判断服务器是否允许$_SERVER
        if (isset($_SERVER)) {
            if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $realip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
                $realip = $_SERVER['HTTP_CLIENT_IP'];
            } else {
                $realip = $_SERVER['REMOTE_ADDR'];
            }
        } else {
            //不允许就使用getenv获取
            if (getenv("HTTP_X_FORWARDED_FOR")) {
                $realip = getenv("HTTP_X_FORWARDED_FOR");
            } elseif (getenv("HTTP_CLIENT_IP")) {
                $realip = getenv("HTTP_CLIENT_IP");
            } else {
                $realip = getenv("REMOTE_ADDR");
            }
        }

        return $realip;
    }
}

if (!function_exists('array_merge_multiple')) {
    /**
     * 多维数组合并
     * @param $array1
     * @param $array2
     * @return array
     * @author 喂喂喂
     */
    function array_merge_multiple($array1, $array2)
    {
        $merge = $array1 + $array2;
        $data = [];
        foreach ($merge as $key => $val) {
            if (isset($array1[$key]) && is_array($array1[$key]) && isset($array2[$key]) && is_array($array2[$key])) {
                $data[$key] = array_merge_multiple($array1[$key], $array2[$key]);
            } else {
                $data[$key] = isset($array2[$key]) ? $array2[$key] : $array1[$key];
            }
        }
        return $data;
    }
}

if (!function_exists('get_month_range')) {
    /**
     * 指定日期范围之内的所有月份
     * @param string $start_date 开始日期
     * @param string $end_date 结束日期
     * @param string $format 返回格式
     * @return array
     * @author 喂喂喂
     */
    function get_month_range(string $start_date, string $end_date, string $format = 'Y-m')
    {
        $end = date($format, strtotime($end_date)); // 转换为月
        $range = [];
        $i = 0;
        do {
            $month = date($format, strtotime($start_date . ' + ' . $i . ' month'));
            $range[] = $month;
            $i++;
        } while ($month < $end);
        return $range;
    }
}

if (!function_exists('get_year_range')) {
    /**
     * 获取年份范围
     * @param string $start_date 开始日期
     * @param string $end_date 结束日期
     * @param string $format 返回格式
     * @return array
     * @author 喂喂喂
     */
    function get_year_range(string $start_date, string $end_date, string $format = 'Y')
    {
        $end = date($format, strtotime($end_date)); // 转换为月
        $range = [];
        $i = 0;
        do {
            $month = date($format, strtotime($start_date . ' + ' . $i . ' year'));
            $range[] = $month;
            $i++;
        } while ($month < $end);
        return $range;
    }
}

if (!function_exists('get_month_days')) {
    /**
     * 获取某月份的所有日期列表
     * @param string $time
     * @param string $format
     * @return array
     * @author 喂喂喂
     */
    function get_month_days($time = '', $format = 'Y-m-d')
    {
        $time = $time != '' ? strtotime($time) : time();
        //获取当前周几
        $week = date('d', $time);
        $date = [];
        for ($i = 1; $i <= date('t', $time); $i++) {
            $date[$i] = date($format, strtotime('+' . ($i - $week) . ' days', $time));
        }
        return $date;
    }
}

if (!function_exists('get_days_range')) {
    /**
     * 指定日期范围之内的所有天
     * @param string $start_date 开始日期
     * @param string $end_date 结束日期
     * @param string $format 返回格式
     * @return array
     * @author 喂喂喂
     */
    function get_days_range(string $start_date, string $end_date, string $format = 'Y-m-d')
    {
        $end = date($format, strtotime($end_date)); // 转换为月
        $range = [];
        $i = 0;
        do {
            $day = date($format, strtotime($start_date . ' + ' . $i . ' day'));
            $range[] = $day;
            $i++;
        } while ($day < $end);
        return $range;
    }
}

if (!function_exists('filtering_html_tags')) {
    /**
     * 过滤HTML的标签，只保留文本
     * @param $string
     * @return string
     * @author 喂喂喂
     */
    function filtering_html_tags($string)
    {
        return strip_tags(htmlspecialchars_decode($string), '');
    }
}

if (!function_exists('get_client_info')) {
    /**
     * 获取IP与浏览器信息、语言
     * @return array
     * @author 喂喂喂
     */
    function get_client_info(): array
    {
        $client_lang = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 5) : '';
        $client_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return [
            'ip'    => get_client_ip(),
            'lang'  => &$client_lang,
            'agent' => &$client_agent,
        ];
    }
}

if (!function_exists('object_to_array')) {
    /**
     * 对象转为数组
     * @param $array 需要转换的对象
     * @return array
     * @author 喂喂喂
     */
    function object_to_array($array): array
    {
        if (is_object($array)) $array = (array)$array;
        if (is_array($array)) {
            foreach ($array as $key => $value) $array[$key] = object_to_array($value);
        }
        return $array;
    }
}

if (!function_exists('xml_to_array')) {
    /**
     * 将xml转为array
     * @throws GlobalException
     * @author 喂喂喂
     */
    function xml_to_array($xml)
    {
        if (!$xml) {
            throw new GlobalException("xml数据异常！");
        }

        // 解决部分json数据误入的问题
        $arr = json_decode($xml, true);
        if (is_array($arr) && !empty($arr)) {
            return $arr;
        }
        // 将XML转为array
        $arr = json_decode(json_encode(simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA)), true);
        return $arr;
    }
}

if (!function_exists('array_to_xml')) {
    /**
     * 输出xml字符
     * @throws GlobalException
     * @author 喂喂喂
     */
    function array_to_xml($arr = []): string
    {
        if (!is_array($arr) || count($arr) <= 0) {
            throw new GlobalException("数组数据异常！");
        }

        $xml = "<xml>";
        foreach ($arr as $key => $val) {
            if (is_numeric($val)) {
                $xml .= "<" . $key . ">" . $val . "</" . $key . ">";
            } else {
                $xml .= "<" . $key . "><![CDATA[" . $val . "]]></" . $key . ">";
            }
        }
        $xml .= "</xml>";
        return $xml;
    }
}

if (!function_exists('get_distance')) {
    /**
     * 经纬度计算两点之间的距离
     * @param $lat1
     * @param $lng1
     * @param $lat2
     * @param $lng2
     * @return int
     * @author 喂喂喂
     */
    function get_distance($lat1, $lng1, $lat2, $lng2): int
    {
        //将角度转为狐度
        $radLat1 = deg2rad($lat1); //deg2rad()函数将角度转换为弧度
        $radLat2 = deg2rad($lat2);
        $radLng1 = deg2rad($lng1);
        $radLng2 = deg2rad($lng2);
        $a = $radLat1 - $radLat2;
        $b = $radLng1 - $radLng2;
        $s = 2 * asin(sqrt(pow(sin($a / 2), 2) + cos($radLat1) * cos($radLat2) * pow(sin($b / 2), 2))) * 6371;
        return round($s, 1);
    }
}

if (!function_exists('del_dir_files')) {
    /**
     * 删除文件夹与下方的所有文件
     * @param $dirName 文件夹名称
     * @param int $delete_dir 是否删除文件夹【1.删除；0.不删除】
     * @author 喂喂喂
     */
    function del_dir_files($dirName, $delete_dir = 1)
    {
        if ($handle = @opendir($dirName)) {
            while (false !== ($item = @readdir($handle))) {
                if ($item != '.' && $item != '..') {
                    if (is_dir($dirName . '/' . $item)) del_dir_files($dirName . '/' . $item); else @unlink($dirName . '/' . $item);
                }
            }
            @closedir($handle);
        }
        if ($delete_dir == 1) @rmdir($dirName);
    }
}

if (!function_exists('write_lock_file')) {
    /**
     * 写入锁文件
     * @param $path
     * @param string $content
     * @author 喂喂喂
     */
    function write_lock_file($path, string $content = '')
    {
        $lock_file = fopen($path . '/lock', 'w+');//创建 锁文件
        fwrite($lock_file, empty($content) ? date('Y-m-d H:i:s') : $content);//写入
    }
}

if (!function_exists('success')) {
    /**
     * 成功响应
     * @param null $data
     * @param string $msg
     * @return JsonResponse
     * @author 喂喂喂
     */
    function success($data = null, string $msg = 'success'): JsonResponse
    {
        return response()->json([
            'code' => 200,
            'msg' => $msg,
            'data' => $data,
            "time" => time(),
        ]);
    }
}

if (!function_exists('error')) {
    /**
     * 错误响应
     * @param string $msg
     * @return JsonResponse
     * @author 喂喂喂
     */
    function error(string $msg = 'error'): JsonResponse
    {
        return response()->json([
            'code' => 201,
            'msg' => $msg,
            "time" => time(),
        ]);
    }
}

if (!function_exists('get_http_type')) {
    /**
     * 获取HTTP类型
     * @return string
     * @author 喂喂喂
     */
    function get_http_type(): string
    {
        return ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
    }
}

if (!function_exists('pageOffset')) {
    /**
     * 公共分页组件
     * @param $result
     * @return mixed
     * @author 喂喂喂
     */
    function pageOffset($result)
    {
        return $result->offset((PAGE - 1) * LIMIT)->limit(LIMIT);
    }
}

if (!function_exists('VkValidator')) {
    /**
     * 公共验证组件
     * @throws GlobalException
     * @author 喂喂喂
     */
    function VkValidator($rules, $messages = [])
    {
        $validator = Validator::make(\request()->input(), $rules, $messages);
        if ($validator->fails()) {
            throw new GlobalException($validator->errors()->first());
        }
    }
}

if (!function_exists('get_full_url')) {
    /**
     * 获取完整链接
     * @param $path
     * @param int $storage
     * @return string
     * @author 喂喂喂
     */
    function get_full_url($path, $storage = 1): string
    {
        $path = preg_replace('#/+#', '/', str_replace('\\', '/', (string)$path));
        $path = preg_replace('#^/?upload/#', '', $path);
        $path = ltrim($path, '/');

        if ($storage == 1) {
            return rtrim((string)vk_config('system_config_basic_appurl'), '/') . '/upload/' . $path;
        } else if ($storage == 2) {
            return rtrim((string)vk_config('attachment_config_oss_endpoint'), '/') . '/upload/' . $path;
        }
        return $path;
    }
}

if (!function_exists('make_dir')) {
    /**
     * 生成目录
     * @param string $dir 为空自动根据日期创建(前面带upload)
     * @return string
     * @author 喂喂喂
     */
    function make_dir(string $dir = ""): string
    {
        if (!$dir) {
            $now = Carbon::now();
            $dir = "upload" .
                DS . $now->year .
                DS . $now->month .
                DS . $now->day;
        }
        $path = public_path($dir);
        File::isDirectory($path) or File::makeDirectory($path, 0777, true, true);
        $basePath = public_path(); // Get the base path of your public directory

        return str_replace($basePath, '', $path);
    }
}

if (!function_exists('create_order_sn')) {
    /**
     * 通用生成唯一订单号
     * @return string
     * @author 喂喂喂
     */
    function create_order_sn(): string
    {
        @date_default_timezone_set("PRC");
        $order_id_main = date('YmdH') . rand(1000, 9999);
        //订单号码主体长度
        $order_id_len = strlen($order_id_main);
        $order_id_sum = 0;
        for ($i = 0; $i < $order_id_len; $i++) {
            $order_id_sum += (int)(substr($order_id_main, $i, 1));
        }
        //唯一订单号码（YYYYMMDDHHIISSNNNNNNNNCC）
        $osn = $order_id_main . str_pad((100 - $order_id_sum % 100) % 100, 2, '0', STR_PAD_LEFT); //生成唯一订单号
        return $osn;
    }
}

if (!function_exists('build_province_tree')) {
    /**
     * 构建省市区街道树
     * @param bool $includeArea 是否包含区
     * @param bool $includeStreet 是否包含街道
     * @return array
     * @author 喂喂喂
     */
    function build_province_tree(bool $includeArea = false, bool $includeStreet = false): array
    {
        // 指定文件缓存 store('file')
        $cache = Cache::store('file');

        // 缓存 key，根据参数不同生成不同缓存
        $cacheKey = 'province_tree_' . ($includeArea ? '1' : '0') . '_' . ($includeStreet ? '1' : '0');

        // 1 小时缓存
        return $cache->remember($cacheKey, 60 * 60, function () use ($includeArea, $includeStreet) {
            $provinces = Province::select(['code','name'])->get();
            $cities    = City::select(['code','province_code','name'])->get();

            // 区
            $areaGroup = [];
            if ($includeArea) {
                $areas = Area::select(['code','city_code','name'])->get();
                foreach ($areas as $area) {
                    $node = (object)[
                        'value' => intval($area->code),
                        'label' => $area->name,
                    ];

                    // 街道
                    if ($includeStreet) {
                        $streets = Street::where('area_code', $area->code)
                            ->select(['code','name'])
                            ->get();
                        $node->children = $streets->map(function($street){
                            return (object)[
                                'value' => intval($street->code),
                                'label' => $street->name,
                            ];
                        })->toArray();
                    }

                    if (!isset($areaGroup[$area->city_code])) {
                        $areaGroup[$area->city_code] = [];
                    }
                    $areaGroup[$area->city_code][] = $node;
                }
            }

            // 市
            $cityGroup = [];
            foreach ($cities as $city) {
                $node = (object)[
                    'value' => intval($city->code),
                    'label' => $city->name,
                ];
                if ($includeArea) {
                    $node->children = $areaGroup[$city->code] ?? [];
                }
                if (!isset($cityGroup[$city->province_code])) {
                    $cityGroup[$city->province_code] = [];
                }
                $cityGroup[$city->province_code][] = $node;
            }

            // 省
            $tree = [];
            foreach ($provinces as $province) {
                $node = (object)[
                    'value' => intval($province->code),
                    'label' => $province->name,
                    'children' => $cityGroup[$province->code] ?? []
                ];
                $tree[] = $node;
            }

            return $tree;
        });
    }
}


if (!function_exists('get_province')) {
    /**
     * 获取省份
     * @param $code
     * @return string
     * @author 喂喂喂
     */
    function get_province($code): string
    {
        if ($code) {
            return Province::where("code", $code)->value("name");
        }
        return "";
    }
}

if (!function_exists('get_city')) {
    /**
     * 获取城市
     * @param $code
     * @return string
     * @author 喂喂喂
     */
    function get_city($code): string
    {
        if ($code) {
            return City::where("code", $code)->value("name");
        }
        return "";
    }
}

if (!function_exists('get_area')) {
    /**
     * 获取区/县
     * @param $code
     * @return string
     * @author 喂喂喂
     */
    function get_area($code): string
    {
        if ($code) {
            return Area::where("code", $code)->value("name");
        }
        return "";
    }
}

if (!function_exists('get_street')) {
    /**
     * 获取街道
     * @param $code
     * @return string
     * @author 喂喂喂
     */
    function get_street($code): string
    {
        if ($code) {
            return Street::where("code", $code)->value("name");
        }
        return "";
    }
}

if (!function_exists('arr_concat_with_commas')) {
    /**
     * 数组以逗号分割转为字符串
     * @param $value
     * @return string
     * @author 喂喂喂
     */
    function arr_concat_with_commas($value): string
    {
        if ($value) {
            $value = implode(",", array_filter($value, function ($item) {
                return $item > 0;
            }));
            if (!empty($value)) {
                return $value;
            }
        }
        return "";
    }
}

if (!function_exists('apply_rent_markup')) {
    /**
     * 根据游戏配置计算租号租客展示价，号主收益仍使用传入的原价。
     */
    function apply_rent_markup(int $gameId, float $ownerPrice): float
    {
        $ownerPrice = round(max(0, $ownerPrice), 2);
        if ($ownerPrice <= 0 || $gameId <= 0) {
            return $ownerPrice;
        }

        $game = Game::query()
            ->select(['id', 'rent_markup_type', 'rent_markup_rate', 'rent_markup_amount'])
            ->find($gameId);
        if (!$game) {
            return $ownerPrice;
        }

        $markup = 0;
        if ((int) ($game->rent_markup_type ?? 0) === 1) {
            $markup = $ownerPrice * max(0, (float) ($game->rent_markup_rate ?? 0)) / 100;
        } elseif ((int) ($game->rent_markup_type ?? 0) === 2) {
            $markup = max(0, (float) ($game->rent_markup_amount ?? 0));
        }

        return round($ownerPrice + $markup, 2);
    }
}


if (!function_exists('get_trees')) {
    /**
     * 无线级树结构处理
     * @param array $data 数据源
     * @param string $idName 主键
     * @param string $fieldName 父级字段
     * @param string $childrenKey 子级字段名
     * @param int $startLevel 顶级 level
     * @return array
     * @author 喂喂喂
     */
    function get_trees(
        array $data,
        string $idName = "id",
        string $fieldName = 'pid',
        string $childrenKey = 'children',
        int $startLevel = 1
    ): array {
        $group = [];
        // 1. 正常分组
        foreach ($data as $item) {
            $group[$item[$fieldName]][] = $item;
        }

        $buildTree = function ($pid, $level) use (&$buildTree, &$group, $idName, $childrenKey) {
            if (!isset($group[$pid])) return [];

            $result = [];

            // 💡 核心优化：加上 & 符号！直接操作内存地址，避免数组重新复制
            foreach ($group[$pid] as &$node) {

                $node['level'] = $level;
                $children = $buildTree($node[$idName], $level + 1);

                // empty() 在 PHP 底层是语言结构，比 if($children) 判断略快一丝
                if (!empty($children)) {
                    $node[$childrenKey] = $children;
                }

                $result[] = $node;
            }

            return $result;
        };

        return $buildTree(0, $startLevel);
    }
}

if (!function_exists('time_ago')) {
    /**
     * 将时间转换为相对时间描述（如：3分钟前）
     * @param int|string|Carbon $timestamp 支持时间戳/日期字符串/Carbon实例
     * @return string
     * @author 喂喂喂
     * @example
     * time_ago(1610000000);            // 时间戳
     * time_ago('2021-01-01 12:00:00'); // 日期字符串
     * time_ago(Carbon::yesterday());   // Carbon实例
     */
    function time_ago($timestamp): string
    {
        // 1. 完美解析各种格式（修复了纯数字时间戳报错的 Bug）
        if ($timestamp instanceof Carbon) {
            $time = $timestamp;
        } elseif (is_numeric($timestamp)) {
            $time = Carbon::createFromTimestamp($timestamp);
        } else {
            $time = Carbon::parse($timestamp);
        }

        $now = Carbon::now();

        if ($time->isFuture()) {
            return '刚刚'; // 或者返回 '未来'
        }

        $diff = $now->diffInSeconds($time, true);

        if ($diff < 60) {
            return '刚刚';
        }

        if (($minutes = (int) $now->diffInMinutes($time, true)) < 60) {
            return $minutes . '分钟前';
        }

        if (($hours = (int) $now->diffInHours($time, true)) < 24) {
            return $hours . '小时前';
        }

        if (($days = (int) $now->diffInDays($time, true)) < 30) {
            return $days . '天前';
        }

        if (($months = (int) $now->diffInMonths($time, true)) < 12) {
            return $months . '个月前';
        }

        return (int) $now->diffInYears($time, true) . '年前';
    }
}

if (!function_exists('get_previous_dates')) {
    /**
     * 获取从指定日期往前推算的日期列表
     * @param string $endDate 结束日期（格式：Y-m-d）
     * @param int $days 要推算的天数
     * @return array 倒序日期数组（最近日期在前）
     * @throws Exception
     * @author 喂喂喂
     * @example
     * get_previous_dates('2023-05-15', 3)
     * // 返回: ['2023-05-15', '2023-05-14', '2023-05-13']
     */
    function get_previous_dates(string $endDate, int $days): array
    {
        $period = new DatePeriod(
            new DateTime($endDate),
            new DateInterval('P1D'),
            $days - 1,
            DatePeriod::EXCLUDE_START_DATE
        );

        $dates = [$endDate];
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        return $dates;
    }
}

if (!function_exists("get_token_to_id")) {
    /**
     * 根据token获取用户ID
     * @param $token
     * @return mixed|null
     * @author 喂喂喂
     */
    function get_token_to_id($token)
    {
        try {
            $payload = JWTAuth::setToken($token)->getPayload();
            return $payload->get("sub"); // JWT 默认用 "sub" 存储用户标识
        } catch (JWTException $e) {
            // 捕获 token 异常，返回 null（或你可以抛异常看你场景需要）
            return null;
        }
    }
}

if (!function_exists("make_random_number")) {
    /**
     * 生成不带前导零的随机数字
     * @param $length
     * @return int
     * @author 喂喂喂
     */
    function make_random_number($length): int
    {
        $firstDigit = rand(1, 9); // 确保第一位不是0
        $otherDigits = '';

        for ($i = 1; $i < $length; $i++) {
            $otherDigits .= rand(0, 9);
        }

        return (int)($firstDigit . $otherDigits);
    }
}

if (!function_exists("make_random_string")) {
    /**
     * 生成唯一码
     * @param int $length
     * @return string
     * @author 喂喂喂
     */
    function make_random_string(int $length = 6): string
    {
        return Str::random($length);
    }
}

if (!function_exists("safe_route")) {
    /**
     * 生成elementUI提交路径
     * @param $name
     * @param array $parameters
     * @param string $default
     * @return string
     * @author 喂喂喂
     */
    function safe_route($name, array $parameters = [], string $default = '#'): string
    {
        try {
            return Route::has($name)
                ? route($name, $parameters)
                : $default;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return $default;
        }
    }
}

if (!function_exists('form_to_build')) {
    /**
     * 生成elementUI格式化
     * @param $form
     * @return array
     * @author 喂喂喂
     */
    function form_to_build($form): array
    {
        $rule = $form->formRule();
        $action = $form->getAction();
        $method = $form->getMethod();
        $title = $form->getTitle();
        $config = (object)$form->formConfig();
        $api = $action;
        $api = str_replace('.html', '', $api);
        return compact('rule', 'action', 'method', 'title', 'config', 'api');
    }
}

if (!function_exists('is_json')) {

    function is_json($string): bool
    {
        if (!is_string($string)) return false;

        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }
}

if (!function_exists('vk_sys_config')) {
    /**
     * 系统配置获取
     * @param $name
     * @return mixed
     * @author 喂喂喂
     */
    function vk_sys_config($name)
    {
        $str = $name;
        if (empty($name)) return false;
        if (strpos($name, ':') !== false) {
            $ex = explode(':', $name);
            $str = "{$ex[0]}.data.$name";
        }
        return config("sys_safe_config.data.{$str}");
    }
}

if (!function_exists('vk_config')) {
    /**
     * 获取系统配置项
     *
     * 支持功能：
     * 1. 单个或多个配置项获取
     * 2. 自动缓存管理
     * 3. 类型安全的返回值
     *
     * @param mixed ...$keys
     * @return mixed 单个配置值时返回对应值，多个时返回键值数组
     * @throws GlobalException
     * @example
     * // 获取单个配置
     * $siteName = vk_config('site_name');
     *
     * // 获取多个配置
     * $configs = vk_config(['site_name', 'site_url']);
     *
     * // 链式调用(支持可变参数)
     * $configs = vk_config('site_name', 'site_url', 'admin_email');
     */
    function vk_config(...$keys)
    {
        try {
            // 统一处理参数格式
            $keys = is_array($keys[0]) ? $keys[0] : $keys;
            $keys = array_filter($keys, function ($value) {
                return $value !== '' && $value !== null;
            }, ARRAY_FILTER_USE_BOTH);

            if (empty($keys)) {
                throw new GlobalException("配置key不能为空");
            }

            // 获取配置服务实例 调用服务方法
            return app(SystemConfigService::class)->getConfigValues($keys);
        } catch (\Throwable $e) {
            // 记录错误日志
            \Log::error("获取配置失败: " . $e->getMessage(), [
                'keys' => $keys,
                'trace' => $e->getTraceAsString()
            ]);

            // 如果是生产环境，返回空值而不是抛出异常
            if (app()->isProduction()) {
                return count($keys) === 1 ? null : array_fill_keys($keys, null);
            }

            throw new GlobalException("获取配置失败: " . $e->getMessage());
        }
    }
}

if (!function_exists('sql_with_bindings')) {

    /**
     * 打印完整 SQL（替换 ? 占位符）
     *
     * @param \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder $query
     * @return string
     */
    function sql_with_bindings($query): string
    {
        $sql = $query->toSql();
        $bindings = $query->getBindings();

        return vsprintf(
            str_replace('?', "'%s'", $sql),
            array_map(function ($binding) {
                if ($binding instanceof \DateTime) {
                    return $binding->format('Y-m-d H:i:s');
                }
                return $binding;
            }, $bindings)
        );
    }
}
