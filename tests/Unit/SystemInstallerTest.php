<?php

namespace Tests\Unit;

use App\Support\SystemInstaller;
use RuntimeException;
use Tests\TestCase;

class SystemInstallerTest extends TestCase
{
    private $temporaryPath;
    private $runtimeAppKey;

    protected function setUp(): void
    {
        parent::setUp();
        $this->runtimeAppKey = getenv('APP_KEY');
        putenv('APP_KEY');
        unset($_ENV['APP_KEY'], $_SERVER['APP_KEY']);
        $this->temporaryPath = sys_get_temp_dir() . '/vk-installer-test-' . bin2hex(random_bytes(6));
        mkdir($this->temporaryPath . '/storage/app', 0777, true);
        mkdir($this->temporaryPath . '/bootstrap/cache', 0777, true);
        mkdir($this->temporaryPath . '/vendor', 0777, true);
        file_put_contents($this->temporaryPath . '/vendor/autoload.php', '<?php');
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->temporaryPath);
        if ($this->runtimeAppKey !== false) {
            putenv('APP_KEY=' . $this->runtimeAppKey);
            $_ENV['APP_KEY'] = $this->runtimeAppKey;
            $_SERVER['APP_KEY'] = $this->runtimeAppKey;
        }
        parent::tearDown();
    }

    public function testInstallLockMarksTheSystemAsInstalled()
    {
        $installer = new SystemInstaller($this->temporaryPath);
        file_put_contents($installer->getLockPath(), '{}');

        $this->assertTrue($installer->hasInstallLock());
        $this->assertTrue($installer->isInstalled());
    }

    public function testConfigurationValidationNormalizesExpectedValues()
    {
        $installer = new SystemInstaller($this->temporaryPath);
        $config = $installer->validateConfig([
            'app_name' => 'VK Admin',
            'app_url' => 'https://example.test/',
            'db_host' => '127.0.0.1',
            'db_port' => '3306',
            'db_database' => 'vk_admin',
            'db_username' => 'root',
            'db_password' => 'secret',
            'db_prefix' => 'vk_',
            'create_database' => '1',
            'admin_account' => 'admin',
            'admin_password' => 'password123',
            'admin_password_confirmation' => 'password123',
            'cache_driver' => 'file',
        ]);

        $this->assertSame('https://example.test', $config['app_url']);
        $this->assertSame(3306, $config['db_port']);
        $this->assertSame('vk_', $config['db_prefix']);
        $this->assertTrue($config['create_database']);
        $this->assertSame('file', $config['cache_driver']);
    }

    public function testConfigurationValidationRejectsInvalidDatabasePrefix()
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('数据表前缀最多 32 位');

        (new SystemInstaller($this->temporaryPath))->validateConfig([
            'app_name' => 'VK Admin',
            'app_url' => 'https://example.test',
            'db_host' => '127.0.0.1',
            'db_port' => 3306,
            'db_database' => 'vk_admin',
            'db_username' => 'root',
            'db_prefix' => 'invalid-prefix',
            'admin_account' => 'admin',
            'admin_password' => 'password123',
            'admin_password_confirmation' => 'password123',
        ]);
    }

    public function testConfigurationValidationRejectsMismatchedPasswords()
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('两次输入的管理员密码不一致');

        (new SystemInstaller($this->temporaryPath))->validateConfig([
            'app_name' => 'VK Admin',
            'app_url' => 'https://example.test',
            'db_host' => '127.0.0.1',
            'db_port' => 3306,
            'db_database' => 'vk_admin',
            'db_username' => 'root',
            'admin_account' => 'admin',
            'admin_password' => 'password123',
            'admin_password_confirmation' => 'different',
        ]);
    }

    private function removeDirectory($directory)
    {
        if (!$directory || !is_dir($directory)) return;
        foreach (scandir($directory) as $item) {
            if ($item === '.' || $item === '..') continue;
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path) && !is_link($path)) {
                $this->removeDirectory($path);
            } else {
                unlink($path);
            }
        }
        rmdir($directory);
    }
}
