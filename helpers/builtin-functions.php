<?php

if (!function_exists('modifyEnv')) {
    /**
     * 安全修改 .env 文件
     * @param array $data 键值对数组，例如 ['APP_URL' => 'http://test.com']
     */
    function modifyEnv(array $data)
    {

        $envFile = app()->environmentFilePath();
        $contents = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            // 1. 安全处理带空格的值（自动加双引号），防止配置错乱
            if (preg_match('/\s/', $value)) {
                $value = '"' . trim($value, '"') . '"';
            }

            $pattern = "/^{$key}=.*/m";

            if (preg_match($pattern, $contents)) {
                // 2. 如果键存在，则替换整行
                $contents = preg_replace($pattern, "{$key}={$value}", $contents);
            } else {
                // 3. 如果键不存在，优雅地追加到文件末尾
                $contents .= "\n{$key}={$value}";
            }
        }

        // 将修改后的内容写回 .env 文件
        file_put_contents($envFile, $contents);

        // 清理缓存使配置生效
        clearSysCache();
    }
}

if (!function_exists('modifyConfig')) {
    /**
     * 动态修改 Config 配置文件
     * ⚠️ 警告：尽量优先使用 modifyEnv，频繁重写 config 文件属于高危操作
     */
    function modifyConfig($name, $value, $key = '')
    {
        // 动态设置当前运行时的 config
        $keyStr = $key ? '.' . $key : '';
        config(["{$name}{$keyStr}" => $value]);

        $array = config($name);
        // 使用 Laravel 助手函数获取配置路径，更规范
        $path = config_path("{$name}.php");

        // 获取 var_export 字符串
        $export = var_export($array, true);

        // 🎨 优化代码美观度：把难看的 array ( 转换成现代的 [ ] 语法
        $export = preg_replace("/^([ ]*)array \(/m", "$1[", $export);
        $export = preg_replace("/^([ ]*)\)/m", "$1]", $export);
        $export = preg_replace("/=>[ ]*\n[ ]*\[/", "=> [", $export);

        $content = "<?php\n\nreturn {$export};\n";

        file_put_contents($path, $content);

        clearSysCache();
    }
}

if (!function_exists('clearSysCache')) {
    /**
     * 清除并重建系统配置缓存（绝对安全，不碰 Redis 业务数据）
     */
    function clearSysCache()
    {
        // 清除底层的配置加速文件
        Artisan::call('config:clear');

        if (config('app.debug')) {
            return;
        }

//        Artisan::call('cache:clear', ['--tags' => 'config']);  // 只清理配置缓存

        // 重新读取最新的 .env 和 config 文件并缓存
        Artisan::call('config:cache');

        // ⚠️ 严禁在这里执行 Artisan::call('cache:clear')，否则会清空用户的 Redis 登录状态和业务缓存！
    }
}


