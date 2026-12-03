<?php

namespace App\Support;

use PDO;
use RuntimeException;
use Throwable;

class SystemInstaller
{
    private $basePath;
    private $lockPath;

    public function __construct($basePath)
    {
        $this->basePath = rtrim($basePath, DIRECTORY_SEPARATOR);
        $this->lockPath = $this->basePath . '/storage/app/install.lock';
    }

    public function getBasePath()
    {
        return $this->basePath;
    }

    public function getLockPath()
    {
        return $this->lockPath;
    }

    public function hasInstallLock()
    {
        return is_file($this->lockPath);
    }

    public function isInstalled()
    {
        return $this->hasInstallLock();
    }

    public function readInstallInfo()
    {
        if (!$this->hasInstallLock()) {
            return [];
        }

        $data = json_decode((string) @file_get_contents($this->lockPath), true);
        return is_array($data) ? $data : [];
    }

    public function environmentChecks()
    {
        $storage = $this->basePath . '/storage';
        $cachePath = $this->basePath . '/bootstrap/cache';
        $envPath = $this->basePath . '/.env';
        $envTarget = is_file($envPath) ? $envPath : $this->basePath;
        $storageWritable = true;
        foreach ([$storage, $storage . '/app', $storage . '/framework', $storage . '/logs'] as $path) {
            if (!is_dir($path) || !is_writable($path)) {
                $storageWritable = false;
                break;
            }
        }

        return [
            [
                'group' => '运行环境',
                'name' => 'PHP 版本',
                'required' => '>= 7.1.3',
                'current' => PHP_VERSION,
                'passed' => version_compare(PHP_VERSION, '7.1.3', '>='),
            ],
            [
                'group' => '运行环境',
                'name' => 'Composer 依赖',
                'required' => 'vendor 已安装',
                'current' => is_file($this->basePath . '/vendor/autoload.php') ? '已安装' : '未安装',
                'passed' => is_file($this->basePath . '/vendor/autoload.php'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'PDO MySQL',
                'required' => '必须开启',
                'current' => extension_loaded('pdo_mysql') ? '已开启' : '未开启',
                'passed' => extension_loaded('pdo_mysql'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'OpenSSL',
                'required' => '必须开启',
                'current' => extension_loaded('openssl') ? '已开启' : '未开启',
                'passed' => extension_loaded('openssl'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'GD',
                'required' => '必须开启',
                'current' => extension_loaded('gd') ? '已开启' : '未开启',
                'passed' => extension_loaded('gd'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'cURL',
                'required' => '必须开启',
                'current' => extension_loaded('curl') ? '已开启' : '未开启',
                'passed' => extension_loaded('curl'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'BCMath',
                'required' => '必须开启',
                'current' => extension_loaded('bcmath') ? '已开启' : '未开启',
                'passed' => extension_loaded('bcmath'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'Fileinfo',
                'required' => '必须开启',
                'current' => extension_loaded('fileinfo') ? '已开启' : '未开启',
                'passed' => extension_loaded('fileinfo'),
            ],
            [
                'group' => 'PHP 扩展',
                'name' => 'ZIP',
                'required' => '必须开启',
                'current' => extension_loaded('zip') ? '已开启' : '未开启',
                'passed' => extension_loaded('zip'),
            ],
            [
                'group' => '目录权限',
                'name' => 'storage',
                'required' => '可写',
                'current' => $storageWritable ? '可写' : '子目录不可写',
                'passed' => $storageWritable,
            ],
            [
                'group' => '目录权限',
                'name' => 'bootstrap/cache',
                'required' => '可写',
                'current' => is_writable($cachePath) ? '可写' : '不可写',
                'passed' => is_dir($cachePath) && is_writable($cachePath),
            ],
            [
                'group' => '目录权限',
                'name' => '.env 配置',
                'required' => '可创建或修改',
                'current' => is_writable($envTarget) ? '可写' : '不可写',
                'passed' => is_writable($envTarget),
            ],
            [
                'group' => '运行配置',
                'name' => 'PHP Session',
                'required' => '必须可用',
                'current' => session_status() === PHP_SESSION_ACTIVE ? '可用' : '不可用',
                'passed' => session_status() === PHP_SESSION_ACTIVE,
            ],
        ];
    }

    public function environmentIsReady()
    {
        foreach ($this->environmentChecks() as $check) {
            if (!$check['passed']) {
                return false;
            }
        }
        return true;
    }

    public function validateConfig(array $input)
    {
        $config = [
            'app_name' => trim(isset($input['app_name']) ? $input['app_name'] : 'VK Admin'),
            'app_url' => rtrim(trim(isset($input['app_url']) ? $input['app_url'] : ''), '/'),
            'db_host' => trim(isset($input['db_host']) ? $input['db_host'] : '127.0.0.1'),
            'db_port' => (int) (isset($input['db_port']) ? $input['db_port'] : 3306),
            'db_database' => trim(isset($input['db_database']) ? $input['db_database'] : ''),
            'db_username' => trim(isset($input['db_username']) ? $input['db_username'] : ''),
            'db_password' => isset($input['db_password']) ? (string) $input['db_password'] : '',
            'db_prefix' => trim(isset($input['db_prefix']) ? $input['db_prefix'] : ''),
            'create_database' => !empty($input['create_database']),
            'reset_database' => !empty($input['reset_database']),
            'admin_account' => trim(isset($input['admin_account']) ? $input['admin_account'] : ''),
            'admin_password' => isset($input['admin_password']) ? (string) $input['admin_password'] : '',
            'cache_driver' => isset($input['cache_driver']) && $input['cache_driver'] === 'redis' ? 'redis' : 'file',
            'redis_host' => trim(isset($input['redis_host']) ? $input['redis_host'] : '127.0.0.1'),
            'redis_port' => (int) (isset($input['redis_port']) ? $input['redis_port'] : 6379),
            'redis_password' => isset($input['redis_password']) ? (string) $input['redis_password'] : '',
            'redis_database' => (int) (isset($input['redis_database']) ? $input['redis_database'] : 0),
        ];

        $errors = [];
        if ($config['app_name'] === '' || $this->length($config['app_name']) > 50) {
            $errors[] = '系统名称不能为空且不能超过 50 个字符';
        }
        if (!filter_var($config['app_url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $config['app_url'])) {
            $errors[] = '请输入正确的系统访问地址（http:// 或 https://）';
        }
        if ($config['db_host'] === '' || preg_match('/[\r\n]/', $config['db_host'])) {
            $errors[] = '数据库地址不能为空';
        }
        if ($config['db_port'] < 1 || $config['db_port'] > 65535) {
            $errors[] = '数据库端口范围应为 1-65535';
        }
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $config['db_database'])) {
            $errors[] = '数据库名只能包含字母、数字、下划线和短横线';
        }
        if ($config['db_username'] === '' || preg_match('/[\r\n]/', $config['db_username'])) {
            $errors[] = '数据库用户名不能为空';
        }
        if (!preg_match('/^[A-Za-z0-9_]{0,32}$/', $config['db_prefix'])) {
            $errors[] = '数据表前缀最多 32 位，只能包含字母、数字和下划线';
        }
        if (!preg_match('/^[A-Za-z0-9_]{3,32}$/', $config['admin_account'])) {
            $errors[] = '管理员账号需为 3-32 位字母、数字或下划线';
        }
        if (strlen($config['admin_password']) < 6 || strlen($config['admin_password']) > 72) {
            $errors[] = '管理员密码需为 6-72 个字符';
        }
        if ($config['admin_password'] !== (isset($input['admin_password_confirmation']) ? (string) $input['admin_password_confirmation'] : '')) {
            $errors[] = '两次输入的管理员密码不一致';
        }
        foreach (['db_password', 'redis_password'] as $secretKey) {
            if (preg_match('/[\r\n]/', $config[$secretKey])) {
                $errors[] = '密码不能包含换行符';
            }
        }
        if ($config['cache_driver'] === 'redis') {
            if ($config['redis_host'] === '' || $config['redis_port'] < 1 || $config['redis_port'] > 65535) {
                $errors[] = 'Redis 地址或端口不正确';
            }
            if ($config['redis_database'] < 0 || $config['redis_database'] > 15) {
                $errors[] = 'Redis 数据库编号范围应为 0-15';
            }
        }

        if (!empty($errors)) {
            throw new RuntimeException(implode('；', $errors));
        }

        return $config;
    }

    public function testDatabase(array $config, $createIfMissing = false, $allowMissing = false)
    {
        if (!extension_loaded('pdo_mysql')) {
            throw new RuntimeException('PDO MySQL 扩展未安装');
        }

        $server = $this->createPdo($config, false);
        $statement = $server->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?');
        $statement->execute([$config['db_database']]);
        $exists = (bool) $statement->fetchColumn();

        if (!$exists && $createIfMissing) {
            $database = str_replace('`', '``', $config['db_database']);
            $server->exec("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $exists = true;
        }
        if (!$exists && $allowMissing) {
            return true;
        }
        if (!$exists) {
            throw new RuntimeException('数据库不存在，请勾选自动创建数据库或先手动创建');
        }

        $database = $this->createPdo($config, true);
        $database->query('SELECT 1');
        return true;
    }

    public function testRedis(array $config)
    {
        if ($config['cache_driver'] !== 'redis') {
            return true;
        }

        $autoload = $this->basePath . '/vendor/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }
        if (!class_exists('Predis\\Client')) {
            throw new RuntimeException('Predis 依赖未安装，无法使用 Redis 缓存');
        }

        try {
            $client = new \Predis\Client([
                'scheme' => 'tcp',
                'host' => $config['redis_host'],
                'port' => $config['redis_port'],
                'password' => $config['redis_password'] !== '' ? $config['redis_password'] : null,
                'database' => $config['redis_database'],
                'timeout' => 2,
            ]);
            $client->ping();
            $client->disconnect();
        } catch (Throwable $e) {
            throw new RuntimeException('Redis 连接失败：' . $e->getMessage());
        }

        return true;
    }

    public function install(array $config)
    {
        if ($this->isInstalled()) {
            throw new RuntimeException('系统已经安装，如需重装请先备份数据并删除安装锁和 .env');
        }
        if (!$this->environmentIsReady()) {
            throw new RuntimeException('服务器环境未通过检测，请修复后重试');
        }

        $lockHandle = $this->acquireInstallLock();
        $envPath = $this->basePath . '/.env';
        $originalEnvExists = is_file($envPath);
        $originalEnv = $originalEnvExists ? file_get_contents($envPath) : null;

        try {
            $this->testDatabase($config, $config['create_database']);
            $this->testRedis($config);

            $tables = $this->databaseTables($config);
            if (!empty($tables) && !$config['reset_database']) {
                throw new RuntimeException(
                    '目标数据库中已存在数据表。为避免覆盖数据，请更换空数据库；如确定重装，请在高级设置中勾选清空已有数据。'
                );
            }
            if (!empty($tables) && $config['reset_database']) {
                $this->dropApplicationTables($config, $tables);
            }

            $env = $this->buildEnvironmentFile($config);
            $this->writeFileAtomically($envPath, $env);
            $this->applyRuntimeEnvironment($config, $env);
            $this->clearBootstrapCache();

            $autoload = $this->basePath . '/vendor/autoload.php';
            if (!is_file($autoload)) {
                throw new RuntimeException('Composer 依赖不存在，请先执行 composer install');
            }
            require_once $autoload;

            $bufferLevel = ob_get_level();
            ob_start();
            try {
                $app = require $this->basePath . '/bootstrap/app.php';
                $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
                $kernel->bootstrap();

                $exitCode = $kernel->call('migrate', ['--force' => true]);
                if ($exitCode !== 0) {
                    throw new RuntimeException('数据库迁移失败：' . trim($kernel->output()));
                }

                $exitCode = $kernel->call('db:seed', [
                    '--class' => 'DatabaseSeeder',
                    '--force' => true,
                ]);
                if ($exitCode !== 0) {
                    throw new RuntimeException('基础数据初始化失败：' . trim($kernel->output()));
                }

                $this->createAdministrator($app, $config);
            } finally {
                while (ob_get_level() > $bufferLevel) {
                    ob_end_clean();
                }
            }
            $this->writeInstallLock($config);

            try {
                $kernel->call('cache:clear');
                $kernel->call('config:clear');
            } catch (Throwable $ignored) {
                // Cache cleanup is best-effort and must not invalidate a completed install.
            }

            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
            @unlink($this->basePath . '/storage/app/installing.lock');

            return $this->readInstallInfo();
        } catch (Throwable $e) {
            if ($originalEnvExists) {
                @file_put_contents($envPath, $originalEnv, LOCK_EX);
            } else {
                @unlink($envPath);
            }
            $this->clearBootstrapCache();
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
            @unlink($this->basePath . '/storage/app/installing.lock');
            throw new RuntimeException($this->friendlyError($e), 0, $e);
        }
    }

    private function createPdo(array $config, $withDatabase)
    {
        $dsn = 'mysql:host=' . $config['db_host'] . ';port=' . $config['db_port'];
        if ($withDatabase) {
            $dsn .= ';dbname=' . $config['db_database'];
        }
        $dsn .= ';charset=utf8mb4';

        try {
            return new PDO($dsn, $config['db_username'], $config['db_password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 5,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (Throwable $e) {
            throw new RuntimeException('MySQL 连接失败：' . $e->getMessage(), 0, $e);
        }
    }

    private function databaseTables(array $config)
    {
        $pdo = $this->createPdo($config, true);
        $statement = $pdo->prepare(
            'SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = ?'
        );
        $statement->execute([$config['db_database'], 'BASE TABLE']);
        $tables = $statement->fetchAll(PDO::FETCH_COLUMN);

        if ($config['db_prefix'] === '') {
            return $tables;
        }

        return array_values(array_filter($tables, function ($table) use ($config) {
            return strpos($table, $config['db_prefix']) === 0;
        }));
    }

    private function dropApplicationTables(array $config, array $tables)
    {
        $pdo = $this->createPdo($config, true);
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        try {
            foreach ($tables as $table) {
                $table = str_replace('`', '``', $table);
                $pdo->exec("DROP TABLE IF EXISTS `{$table}`");
            }
        } finally {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    private function buildEnvironmentFile(array $config)
    {
        $example = $this->basePath . '/.env.example';
        $content = is_file($example) ? (string) file_get_contents($example) : '';
        $appKey = 'base64:' . base64_encode(random_bytes(32));
        $values = [
            'APP_NAME' => $config['app_name'],
            'APP_ENV' => 'production',
            'APP_KEY' => $appKey,
            'APP_DEBUG' => 'false',
            'APP_URL' => $config['app_url'],
            'DB_CONNECTION' => 'mysql',
            'DATABASE_URL' => '',
            'DB_HOST' => $config['db_host'],
            'DB_PORT' => (string) $config['db_port'],
            'DB_DATABASE' => $config['db_database'],
            'DB_USERNAME' => $config['db_username'],
            'DB_PASSWORD' => $config['db_password'],
            'DB_PREFIX' => $config['db_prefix'],
            'DB_SOCKET' => '',
            'MYSQL_ATTR_SSL_CA' => '',
            'CACHE_DRIVER' => $config['cache_driver'],
            'SESSION_DRIVER' => 'file',
            'QUEUE_CONNECTION' => 'sync',
            'REDIS_HOST' => $config['redis_host'],
            'REDIS_URL' => '',
            'REDIS_CLIENT' => 'predis',
            'REDIS_PASSWORD' => $config['redis_password'] === '' ? 'null' : $config['redis_password'],
            'REDIS_PORT' => (string) $config['redis_port'],
            'REDIS_DB' => (string) $config['redis_database'],
            'REDIS_CACHE_DB' => (string) min(15, $config['redis_database'] + 1),
        ];

        foreach ($values as $key => $value) {
            $line = $key . '=' . $this->quoteEnvironmentValue($value);
            if (preg_match('/^' . preg_quote($key, '/') . '\s*=.*$/m', $content)) {
                $content = preg_replace('/^' . preg_quote($key, '/') . '\s*=.*$/m', $line, $content, 1);
            } else {
                $content = rtrim($content) . PHP_EOL . $line . PHP_EOL;
            }
        }

        return rtrim($content) . PHP_EOL;
    }

    private function quoteEnvironmentValue($value)
    {
        $value = (string) $value;
        if ($value === '' || preg_match('/^[A-Za-z0-9_.:\/-]+$/', $value)) {
            return $value;
        }

        return '"' . str_replace(
            ['\\', '"', '$'],
            ['\\\\', '\\"', '\\$'],
            $value
        ) . '"';
    }

    private function applyRuntimeEnvironment(array $config, $envContent)
    {
        $runtime = [
            'APP_NAME' => $config['app_name'],
            'APP_ENV' => 'production',
            'APP_DEBUG' => 'false',
            'APP_URL' => $config['app_url'],
            'DB_CONNECTION' => 'mysql',
            'DATABASE_URL' => '',
            'DB_HOST' => $config['db_host'],
            'DB_PORT' => (string) $config['db_port'],
            'DB_DATABASE' => $config['db_database'],
            'DB_USERNAME' => $config['db_username'],
            'DB_PASSWORD' => $config['db_password'],
            'DB_PREFIX' => $config['db_prefix'],
            'DB_SOCKET' => '',
            'MYSQL_ATTR_SSL_CA' => '',
            'CACHE_DRIVER' => $config['cache_driver'],
            'SESSION_DRIVER' => 'file',
            'QUEUE_CONNECTION' => 'sync',
            'REDIS_HOST' => $config['redis_host'],
            'REDIS_URL' => '',
            'REDIS_CLIENT' => 'predis',
            'REDIS_PASSWORD' => $config['redis_password'] === '' ? 'null' : $config['redis_password'],
            'REDIS_PORT' => (string) $config['redis_port'],
            'REDIS_DB' => (string) $config['redis_database'],
            'REDIS_CACHE_DB' => (string) min(15, $config['redis_database'] + 1),
        ];

        if (preg_match('/^APP_KEY\s*=\s*(.+)$/m', $envContent, $matches)) {
            $runtime['APP_KEY'] = trim($matches[1], " \t\n\r\0\x0B\"'");
        }
        foreach ($runtime as $key => $value) {
            // Shared-hosting providers commonly disable putenv(). Laravel
            // reads these superglobals before getenv(), so this is sufficient
            // for the current installer request and keeps the JSON response clean.
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }

    private function createAdministrator($app, array $config)
    {
        $db = $app->make('db')->connection();
        $hash = $app->make('hash');
        $now = date('Y-m-d H:i:s');

        $db->transaction(function () use ($db, $hash, $config, $now) {
            $db->table('role_menu')->where('role_id', 1)->delete();
            $db->table('user_role')->where('role_id', 1)->orWhere('user_id', 1)->delete();
            $db->table('user')->where('id', 1)->orWhere('account', $config['admin_account'])->delete();
            $db->table('role')->where('id', 1)->orWhere('name', '超级管理员')->delete();

            $db->table('role')->insert([
                'id' => 1,
                'name' => '超级管理员',
                'description' => '系统最高权限角色',
                'status' => 1,
                'create_id' => 0,
                'update_id' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $db->table('user')->insert([
                'id' => 1,
                'account' => $config['admin_account'],
                'nickname' => '超级管理员',
                'password' => $hash->make($config['admin_password']),
                'status' => 1,
                'create_id' => 0,
                'update_id' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $db->table('user_role')->insert([
                'user_id' => 1,
                'role_id' => 1,
            ]);

            $db->table('sys_config')
                ->where('key', 'system_config_basic_appurl')
                ->update(['value' => $config['app_url'], 'updated_at' => $now]);
            $db->table('sys_config')
                ->where('key', 'system_config_basic_name')
                ->update(['value' => $config['app_name'], 'updated_at' => $now]);
        });
    }

    private function writeInstallLock(array $config)
    {
        $directory = dirname($this->lockPath);
        if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('无法创建安装锁目录');
        }

        $data = [
            'installed_at' => date(DATE_ATOM),
            'app_name' => $config['app_name'],
            'app_url' => $config['app_url'],
            'admin_account' => $config['admin_account'],
            'version' => '1.2.0',
        ];
        $this->writeFileAtomically(
            $this->lockPath,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL
        );
    }

    private function writeFileAtomically($path, $content)
    {
        $temporary = $path . '.tmp-' . bin2hex(random_bytes(4));
        if (@file_put_contents($temporary, $content, LOCK_EX) === false) {
            throw new RuntimeException('无法写入文件：' . $path);
        }
        @chmod($temporary, 0644);
        if (!@rename($temporary, $path)) {
            @unlink($temporary);
            throw new RuntimeException('无法替换文件：' . $path);
        }
    }

    private function clearBootstrapCache()
    {
        foreach (['config.php', 'routes.php', 'compiled.php'] as $file) {
            $path = $this->basePath . '/bootstrap/cache/' . $file;
            if (is_file($path) && is_writable($path)) {
                @unlink($path);
            }
        }
    }

    private function acquireInstallLock()
    {
        $path = $this->basePath . '/storage/app/installing.lock';
        $handle = @fopen($path, 'c+');
        if (!$handle || !flock($handle, LOCK_EX | LOCK_NB)) {
            if (is_resource($handle)) fclose($handle);
            throw new RuntimeException('另一个安装任务正在执行，请稍后再试');
        }
        return $handle;
    }

    private function friendlyError(Throwable $e)
    {
        $message = trim($e->getMessage());
        $message = preg_replace('/\s+/', ' ', $message);

        $replacements = [
            '/SQLSTATE\[HY000\] \[1045\].*/i' => '数据库账号或密码错误，MySQL 拒绝连接',
            '/SQLSTATE\[HY000\] \[2002\].*/i' => '无法连接 MySQL，请检查数据库地址、端口及服务状态',
            '/Access denied for user.*/i' => '数据库账号权限不足，请检查账号授权',
        ];
        foreach ($replacements as $pattern => $replacement) {
            if (preg_match($pattern, $message)) {
                return $replacement;
            }
        }

        return $message !== '' ? $message : '安装失败，请检查服务器日志';
    }

    private function length($value)
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }
}
