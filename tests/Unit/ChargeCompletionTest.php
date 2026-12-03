<?php

namespace Tests\Unit;

use App\Events\MemberMoneyUpdated;
use App\Events\MemberScoreUpdated;
use App\Exceptions\GlobalException;
use App\Services\Finance\FinanceService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ChargeCompletionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'upgrade_testing',
            'database.connections.upgrade_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
        ]);
        Event::fake([MemberMoneyUpdated::class, MemberScoreUpdated::class]);
        Schema::create('charge_record', function (Blueprint $table) {
            $table->id();
            $table->string('order_sn');
            $table->string('provider');
            $table->integer('member_id');
            $table->integer('payment_channel_id');
            $table->integer('status');
            $table->decimal('price', 10, 2);
            $table->decimal('give_price', 10, 2)->default(0);
            $table->integer('give_score')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->integer('parent_id')->default(0);
            $table->softDeletes();
        });
        DB::table('member')->insert(['id' => 1]);
        DB::table('charge_record')->insert([
            'order_sn' => 'C123', 'provider' => 'wxpay', 'member_id' => 1,
            'payment_channel_id' => 7, 'price' => 1.23, 'status' => 1,
        ]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('upgrade_testing');
        parent::tearDown();
    }

    public function testRepeatedWechatNotificationsCreditTheOrderOnce(): void
    {
        $service = new FinanceService();
        $payload = ['amount' => ['total' => 123]];
        $service->completed('C123', $payload, 7);
        $service->completed('C123', $payload, 7);

        $this->assertSame(2, DB::table('charge_record')->value('status'));
        Event::assertDispatchedTimes(MemberMoneyUpdated::class, 2);
        Event::assertDispatchedTimes(MemberScoreUpdated::class, 1);
    }

    public function testAlipayAmountsAreValidatedInYuan(): void
    {
        DB::table('charge_record')->update(['provider' => 'alipay']);
        (new FinanceService())->completed('C123', ['total_amount' => '1.23'], 7);

        $this->assertSame(2, DB::table('charge_record')->value('status'));
        Event::assertDispatchedTimes(MemberScoreUpdated::class, 1);
    }

    #[DataProvider('invalidPayments')]
    public function testInvalidNotificationsLeaveTheOrderPending(array $payload, int $channelId): void
    {
        try {
            (new FinanceService())->completed('C123', $payload, $channelId);
            $this->fail('无效回调应被拒绝');
        } catch (GlobalException $exception) {
            $this->assertSame(1, DB::table('charge_record')->value('status'));
            $this->assertSame(0, DB::transactionLevel());
            Event::assertNotDispatched(MemberMoneyUpdated::class);
        }
    }

    public static function invalidPayments(): array
    {
        return [
            'wrong amount' => [['amount' => ['total' => 1]], 7],
            'missing amount' => [[], 7],
            'wrong channel' => [['amount' => ['total' => 123]], 8],
        ];
    }
}
