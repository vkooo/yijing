<?php

namespace Tests\Unit;

use App\Services\System\SystemConfigService;
use App\User;
use App\Utils\MailUtil;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UpgradeRuntimeCompatibilityTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public static function relativeTimes(): array
    {
        return [
            ['2026-11-11 11:59:30', '刚刚'],
            ['2026-11-11 11:59:00', '1分钟前'],
            ['2026-11-11 11:54:30', '5分钟前'],
            ['2026-11-11 09:45:00', '2小时前'],
            ['2026-11-09 11:00:00', '2天前'],
            ['2026-09-11 11:00:00', '2个月前'],
            ['2024-11-11 11:00:00', '2年前'],
            ['2026-11-11 12:01:00', '刚刚'],
        ];
    }

    #[DataProvider('relativeTimes')]
    public function testRelativeTimesUseWholePositiveUnits(string $date, string $expected): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-11 12:00:00'));
        $time = Carbon::parse($date);

        $this->assertSame($expected, time_ago($date));
        $this->assertSame($expected, time_ago($time));
        $this->assertSame($expected, time_ago($time->getTimestamp()));
        $this->assertSame($expected, time_ago((string) $time->getTimestamp()));
        $this->assertSame($date, $time->format('Y-m-d H:i:s'));
    }

    public static function smtpModes(): array
    {
        return [
            'ssl on custom port' => ['ssl', 2465, true, false, false],
            'starttls' => ['tls', 587, false, true, true],
            'unencrypted' => ['none', 465, false, false, false],
        ];
    }

    #[DataProvider('smtpModes')]
    public function testSmtpSettingsAreAppliedToSymfonyTransport(
        string $encryption,
        int $port,
        bool $implicitTls,
        bool $autoTls,
        bool $requireTls
    ): void {
        $settings = Mockery::mock(SystemConfigService::class);
        $settings->shouldReceive('getConfigValues')->once()->andReturn([
            'mail_config_smtp_driver' => 'smtp',
            'mail_config_smtp_host' => 'smtp.example.test',
            'mail_config_smtp_port' => $port,
            'mail_config_smtp_username' => 'test-user',
            'mail_config_smtp_password' => 'test-password',
            'mail_config_smtp_encryption' => $encryption,
        ]);
        $this->app->instance(SystemConfigService::class, $settings);

        MailUtil::configureMailer();
        $transport = Mail::mailer()->getSymfonyTransport();

        $this->assertSame('smtp.example.test', $transport->getStream()->getHost());
        $this->assertSame($port, $transport->getStream()->getPort());
        $this->assertSame('test-user', $transport->getUsername());
        $this->assertSame($implicitTls, $transport->getStream()->isTLS());
        $this->assertSame($autoTls, $transport->isAutoTls());
        $this->assertSame($requireTls, $transport->isTlsRequired());
    }

    public function testSmtpChangesReplacePreviouslyResolvedMailers(): void
    {
        config(['mail.driver' => 'smtp', 'mail.host' => 'old.example.test', 'mail.port' => 587]);
        $oldMailer = Mail::mailer();
        $settings = Mockery::mock(SystemConfigService::class);
        $settings->shouldReceive('getConfigValues')->once()->andReturn([
            'mail_config_smtp_host' => 'new.example.test',
        ]);
        $this->app->instance(SystemConfigService::class, $settings);

        MailUtil::configureMailer();
        $newMailer = Mail::mailer();

        $this->assertNotSame($oldMailer, $newMailer);
        $this->assertSame('new.example.test', $newMailer->getSymfonyTransport()->getStream()->getHost());
    }

    public function testUserFactoryUsesTheCurrentEloquentFactoryApi(): void
    {
        $user = User::factory()->make();

        $this->assertInstanceOf(User::class, $user);
        $this->assertNotEmpty($user->name);
        $this->assertNotEmpty($user->email);
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertFalse($user->exists);
    }
}
