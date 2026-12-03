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

use App\Exceptions\GlobalException;
use App\Models\Common\Area;
use App\Models\Common\City;
use App\Models\Common\Province;
use App\Models\Common\Street;
use Carbon\Carbon;
use Tymon\JWTAuth\Exceptions\JWTException;
if ( !function_exists('get_client_ip') ) {
    /**
     * 获取客户端IP地址
     * @return mixed 返回IP
     * @author 喂喂喂
     */
    function get_client_ip(){
        //判断服务器是否允许$_SERVER
        if(isset($_SERVER)){
            if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])){
                $realip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            }elseif(isset($_SERVER['HTTP_CLIENT_IP'])) {
                $realip = $_SERVER['HTTP_CLIENT_IP'];
            }else{
                $realip = $_SERVER['REMOTE_ADDR'];
            }
        }else{
            //不允许就使用getenv获取
            if(getenv("HTTP_X_FORWARDED_FOR")){
                $realip = getenv( "HTTP_X_FORWARDED_FOR");
            }elseif(getenv("HTTP_CLIENT_IP")) {
                $realip = getenv("HTTP_CLIENT_IP");
            }else{
                $realip = getenv("REMOTE_ADDR");
            }
        }

        return $realip;
    }
}

if ( !function_exists('array_merge_multiple') ) {
    /**
     * 多维数组合并
     *
     * @param $array1
     * @param $array2
     *
     * @return array
     */
    function array_merge_multiple($array1, $array2)
    {
        $merge = $array1 + $array2;
        $data = [];
        foreach ($merge as $key => $val) {
            if ( isset($array1[$key]) && is_array($array1[$key]) && isset($array2[$key]) && is_array($array2[$key]) ) {
                $data[$key] = array_merge_multiple($array1[$key], $array2[$key]);
            } else {
                $data[$key] = isset($array2[$key]) ? $array2[$key] : $array1[$key];
            }
        }
        return $data;
    }
}

if ( !function_exists('get_month_range') ) {
    /**
     * 指定日期范围之内的所有月份
     *
     * @param  string  $start_date  开始日期
     * @param  string  $end_date    结束日期
     * @param  string  $format      返回格式
     *
     * @return array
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
        } while ( $month < $end );
        return $range;
    }
}

if ( !function_exists('get_year_range') ) {
    function get_year_range(string $start_date, string $end_date, string $format = 'Y')
    {
        $end = date($format, strtotime($end_date)); // 转换为月
        $range = [];
        $i = 0;
        do {
            $month = date($format, strtotime($start_date . ' + ' . $i . ' year'));
            $range[] = $month;
            $i++;
        } while ( $month < $end );
        return $range;
    }
}

if ( !function_exists('get_month_days') ) {
    /**
     * 获取某月份的所有日期列表
     *
     * @param  string  $time
     * @param  string  $format
     *
     * @return array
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

if ( !function_exists('get_days_range') ) {
    /**
     * 指定日期范围之内的所有天
     *
     * @param  string  $start_date  开始日期
     * @param  string  $end_date    结束日期
     * @param  string  $format      返回格式
     *
     * @return array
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
        } while ( $day < $end );
        return $range;
    }
}


if ( !function_exists('filtering_html_tags') ) {
    /**
     * 过滤HTML的标签，只保留文本
     *
     * @param $string
     *
     * @return string
     */
    function filtering_html_tags($string)
    {
        return strip_tags(htmlspecialchars_decode($string), '');
    }
}

if ( !function_exists('get_client_info') ) {
    /**
     * 获取IP与浏览器信息、语言
     *
     * @return array
     */
    function get_client_info() : array
    {
        if ( isset($_SERVER['HTTP_X_FORWARDED_FOR']) ) {
            $XFF = $_SERVER['HTTP_X_FORWARDED_FOR'];
            $client_pos = strpos($XFF, ', ');
            $client_ip = false !== $client_pos ? substr($XFF, 0, $client_pos) : $XFF;
            unset($XFF, $client_pos);
        } else $client_ip = $_SERVER['HTTP_CLIENT_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? $_SERVER['LOCAL_ADDR'] ?? '0.0.0.0';
        $client_lang = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 5) : '';
        $client_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return [
            'ip'    => &$client_ip,
            'lang'  => &$client_lang,
            'agent' => &$client_agent,
        ];
    }
}

if ( !function_exists('object_to_array') ) {
    /**
     * [object_to_array 对象转为数组]
     *
     * @Author           :10132143203@qq.com
     * @对象转为数组
     *
     * @param  $array  [需要转换的对象]
     *
     * @return                               array         [description]
     */
    function object_to_array($array): array
    {
        if ( is_object($array) ) $array = (array)$array;
        if ( is_array($array) ) {
            foreach ($array as $key => $value) $array[$key] = object_to_array($value);
        }
        return $array;
    }
}


if ( !function_exists('xml_to_array') ) {

    /**
     * 将xml转为array
     * @throws GlobalException
     */
    function xml_to_array($xml)
    {
        if ( !$xml ) {
            throw new GlobalException("xml数据异常！");
        }

        // 解决部分json数据误入的问题
        $arr = json_decode($xml, true);
        if ( is_array($arr) && !empty($arr) ) {
            return $arr;
        }
        // 将XML转为array
        $arr = json_decode(json_encode(simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA)), true);
        return $arr;
    }
}

if ( !function_exists('array_to_xml') ) {

    /**
     * 输出xml字符
     * @throws GlobalException
     */
    function array_to_xml($arr = []): string
    {
        if ( !is_array($arr) || count($arr) <= 0 ) {
            throw new GlobalException("数组数据异常！");
        }

        $xml = "<xml>";
        foreach ($arr as $key => $val) {
            if ( is_numeric($val) ) {
                $xml .= "<" . $key . ">" . $val . "</" . $key . ">";
            } else {
                $xml .= "<" . $key . "><![CDATA[" . $val . "]]></" . $key . ">";
            }
        }
        $xml .= "</xml>";
        return $xml;
    }
}

if ( !function_exists('get_distance') ) {
    /**
     * @param $lat1
     * @param $lng1
     * @param $lat2
     * @param $lng2
     * @return int
     *
     * 经纬度计算两点之间的距离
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

if ( !function_exists('del_dir_files') ) {
    /**
     * 删除文件夹与下方的所有文件
     *
     * @param       $dirName     // 文件夹名称
     * @param  int  $delete_dir  是否删除文件夹【1.删除；0.不删除】
     */
    function del_dir_files($dirName, $delete_dir = 1)
    {
        if ( $handle = @opendir($dirName) ) {
            while ( false !== ($item = @readdir($handle)) ) {
                if ( $item != '.' && $item != '..' ) {
                    if ( is_dir($dirName . '/' . $item) ) del_dir_files($dirName . '/' . $item); else @unlink($dirName . '/' . $item);
                }
            }
            @closedir($handle);
        }
        if ( $delete_dir == 1 ) @rmdir($dirName);
    }
}

if ( !function_exists('write_lock_file') ) {
    /**
     * 写入锁文件
     *
     * @param $path
     * @param string $content
     */
    function write_lock_file($path, string $content = '')
    {
        $lock_file = fopen($path . '/lock', 'w+');//创建 锁文件
        fwrite($lock_file, empty($content) ? date('Y-m-d H:i:s') : $content);//写入
    }
}

if (!function_exists('success')) {
    function success($data = null , $msg = 'success'): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'code' => 200,
            'msg' => $msg,
            'data' => $data,
        ]);
    }
}

if (!function_exists('error')) {
    function error($msg = 'error'): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'code' => 201,
            'msg' => $msg,
        ]);
    }
}

if (!function_exists('getHttpType')) {
    function getHttpType(): string
    {
        return ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
    }
}

if (!function_exists('pageOffset')) {
    /**
     * 公共分页组件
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
     */
    function VkValidator($rules, $messages = [])
    {
        $validator = Validator::make(\request()->input(), $rules, $messages);
        if ($validator->fails()){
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
     */
    function get_full_url($path, $storage = 1): string
    {
        if ($storage == 1){
            if (strpos($path, 'upload' . DS) === 0) {
                $path = ltrim($path, "upload" . DS);
            }
            return config("app.url") .DS. "upload" .DS. $path;
//            return asset('upload/' . $path);
        }else if($storage == 2){
            if (strpos($path, 'upload' . DS) === 0) {
                $path = ltrim($path, "upload" . DS);
            }
            return config("upload.oss.url") .DS. "upload" .DS. $path;
        }
        return $path;
    }
}

if (!function_exists('generate_dir')) {
    /**
     * 生成目录
     * @param string $dir 为空自动根据日期创建(前面带upload)
     * @return string
     */
    function generate_dir(string $dir = ""): string
    {
        if (!$dir){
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

if (!function_exists('get_province')) {
    /**
     * 获取省份
     * @param $code
     * @return string
     */
    function get_province($code): string
    {
        if ($code){
            $data = Province::where("code", $code)->first();
            return $data->name;
        }
        return "";
    }
}

if (!function_exists('get_city')) {
    /**
     * 获取城市
     * @param $code
     * @return string
     */
    function get_city($code): string
    {
        if ($code){
            $data = City::where("code", $code)->first();
            return $data->name;
        }
        return "";
    }
}

if (!function_exists('get_area')) {
    /**
     * 获取区/县
     * @param $code
     * @return string
     */
    function get_area($code): string
    {
        if ($code){
            $data = Area::where("code", $code)->first();
            return $data->name;
        }
        return "";
    }
}

if (!function_exists('get_street')) {
    /**
     * 获取街道
     * @param $code
     * @return string
     */
    function get_street($code): string
    {
        if ($code){
            $data = Street::where("code", $code)->first();
            return $data->name;
        }
        return "";
    }
}

if (!function_exists('arr_concat_with_commas')) {
    /**
     * 数组以逗号分割转为字符串
     * @param $value
     * @return string
     */
    function arr_concat_with_commas($value): string
    {
        if ($value){
            $value = implode(",", array_filter($value, function ($item){
                return $item > 0;
            }));
            if (!empty($value)){
                return $value;
            }
        }
        return "";
    }
}

// 数组转换为 树结构
//if (!function_exists('getTrees')) {
//    function getTrees($array, $column = "pid", $pid = 0): array
//    {
//        if (!is_array($array)){
//            $array = $array->toArray();
//        }
//        $arr = array();
//        foreach ($array as $key => &$value) {
//            if ($value[$column] == $pid) {
//                $id = $value['id'];
//                unset($array[$key]);
//                if($children = getTrees($array, $column, $id)) {
//                    $value['children'] = $children;
//                }
//                $arr[] = $value;
//            }
//        }
//        return $arr;
//    }
//}


/**
 * 无线级树结构处理
 *
 * @param array $data 数据源
 * @param string $idName 主键
 * @param string $fieldName 父级字段
 * @param string $childrenKey 子级字段名
 * @return array
 */
if (!function_exists('getTrees')) {
    function getTrees(array $data, string $idName = "id", string $fieldName = 'pid', $childrenKey = 'children'): array
    {
        $items = [];
        foreach ($data as $item) {
            $items[$item[$idName]] = $item;
        }
        $result = array();
        foreach ($items as $item) {
            if (isset($items[$item[$fieldName]]) && $item[$fieldName] != $item[$idName]) {
                $items[$item[$fieldName]][$childrenKey][] = &$items[$item[$idName]];
            } else if ($item[$fieldName] == 0) {
                $result[] = &$items[$item[$idName]];
            }
        }
        return $result;
    }
}

if (!function_exists('time_ago')) {
    /**
     * 将时间转换为相对时间描述（如：3分钟前）
     *
     * @param int|string|Carbon $timestamp 支持时间戳/日期字符串/Carbon实例
     * @return string
     *
     * @example
     * time_ago(1610000000);            // 时间戳
     * time_ago('2021-01-01 12:00:00'); // 日期字符串
     * time_ago(Carbon::yesterday());   // Carbon实例
     */
    function time_ago($timestamp): string
    {
        $time = $timestamp instanceof Carbon ? $timestamp : Carbon::parse($timestamp);
        $now = Carbon::now();

        $diff = $now->diffInSeconds($time);

        if ($diff < 60) {
            return '刚刚';
        }

        if (($minutes = $now->diffInMinutes($time)) < 60) {
            return $minutes . '分钟前';
        }

        if (($hours = $now->diffInHours($time)) < 24) {
            return $hours . '小时前';
        }

        if (($days = $now->diffInDays($time)) < 30) {
            return $days . '天前';
        }

        if (($months = $now->diffInMonths($time)) < 12) {
            return $months . '个月前';
        }

        return $now->diffInYears($time) . '年前';
    }
}

if (!function_exists('vk_sys_config')) {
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

if (!function_exists('get_previous_dates')) {
    /**
     * 获取从指定日期往前推算的日期列表
     *
     * @param string $endDate 结束日期（格式：Y-m-d）
     * @param int $days 要推算的天数
     * @return array 倒序日期数组（最近日期在前）
     * @throws Exception
     *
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

if (!function_exists("get_token_to_id")){
    /**
     * 根据token获取用户ID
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

if (!function_exists("generate_random_number")){
    /**
     * 生成不带前导零的随机数字
     */
    function generate_random_number($length): int
    {
        $firstDigit = rand(1, 9); // 确保第一位不是0
        $otherDigits = '';

        for ($i = 1; $i < $length; $i++) {
            $otherDigits .= rand(0, 9);
        }

        return (int) ($firstDigit . $otherDigits);
    }
}
if (!function_exists("generate_random_string")) {
    /**
     * 生成唯一码
     */
    function generate_random_string($length = 6): string
    {
        return  Str::random($length);
    }
}

if (!function_exists("safe_route")) {
    /**
     * 生成elementUI提交路径
     */
    function safe_route($name, $parameters = [], $default = '#'): string
    {
        try {
            return Route::has($name)
                ? route($name, $parameters)
                : $default;
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return $default;
        }
    }
}

if (!function_exists('form_to_build')) {
    /**
     * 生成elementUI格式化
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
