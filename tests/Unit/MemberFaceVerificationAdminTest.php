<?php

namespace Tests\Unit;

use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Models\Member\MemberFaceVerifyRecord;
use App\Models\Member\MemberLevel;
use App\Models\Member\MemberRealname;
use App\Models\Member\MemberThird;
use App\Services\Member\AuthService;
use App\Services\Member\MemberFaceVerifyService;
use App\Services\Member\MemberService;
use App\Services\System\SystemConfigService;
use App\Utils\AliyunFaceVerifyUtil;
use App\Utils\SmsUtil;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class MemberFaceVerificationAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'member_face_testing',
            'database.connections.member_face_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
        ]);
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->integer('is_realname')->default(1);
            $table->timestamp('withdraw_face_verified_at')->nullable();
            $table->string('realname')->nullable();
            $table->string('id_card')->nullable();
            $table->string('nickname')->nullable();
            $table->string('avatar')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->integer('sex')->default(0);
            $table->integer('status')->default(1);
            $table->string('ali_name')->nullable();
            $table->string('ali_account')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('member_realname', function (Blueprint $table) {
            $table->id();
            $table->integer('member_id');
            $table->integer('status');
            $table->string('remark')->nullable();
            $table->string('verify_message')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('member_face_verify_record', function (Blueprint $table) {
            $table->id();
            $table->integer('member_id');
            $table->string('scene');
            $table->integer('status');
            $table->string('certify_id')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('request_id')->nullable();
            $table->string('result_code')->nullable();
            $table->string('fail_reason')->nullable();
            $table->text('raw_response')->nullable();
            $table->timestamps();
        });
        DB::table('member')->insert([
            'id' => 1, 'realname' => '测试会员', 'id_card' => '110101199001010011', 'nickname' => '测试会员',
        ]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('member_face_testing');
        parent::tearDown();
    }

    public function testApprovalPersistsAndIsUsedByTheFormAndWithdrawalCheck(): void
    {
        Cache::put('member:1', ['outdated' => true]);
        Cache::put('face_verify:withdraw:fail:1', 3);
        Cache::put('face_verify:withdraw:lock:1', time() + 600);
        $service = $this->app->make(MemberService::class);

        $service->update(['id' => 1, 'face_verified' => 1]);

        $this->assertNotNull(DB::table('member')->value('withdraw_face_verified_at'));
        $this->assertNull(Cache::get('member:1'));
        $this->assertNull(Cache::get('face_verify:withdraw:fail:1'));
        $this->assertNull(Cache::get('face_verify:withdraw:lock:1'));
        $this->faceService()->ensureWithdrawAllowed(Member::find(1));

        $config = Mockery::mock(SystemConfigService::class);
        $config->shouldReceive('getConfigValues')->andReturn(null);
        $this->app->instance(SystemConfigService::class, $config);
        $rules = $service->buildForm(1)['rule'];
        $faceField = collect($rules)->firstWhere('field', 'face_verified');
        $this->assertSame(1, $faceField['value']);
    }

    public function testRepeatedApprovalPreservesTheVerificationTime(): void
    {
        DB::table('member')->update(['withdraw_face_verified_at' => '2026-11-10 01:02:03']);

        $this->app->make(MemberService::class)->update(['id' => 1, 'face_verified' => 1]);

        $this->assertSame('2026-11-10 01:02:03', DB::table('member')->value('withdraw_face_verified_at'));
    }

    public function testRevokingFaceVerificationBlocksWithdrawals(): void
    {
        DB::table('member')->update(['withdraw_face_verified_at' => '2026-11-10 01:02:03']);
        DB::table('member_face_verify_record')->insert([
            'member_id' => 1, 'scene' => 'alipay_bind', 'status' => 2, 'verified_at' => '2026-11-10 01:02:03',
        ]);

        $this->app->make(MemberService::class)->update(['id' => 1, 'face_verified' => 0]);

        $this->assertNull(DB::table('member')->value('withdraw_face_verified_at'));
        $this->assertSame(4, DB::table('member_face_verify_record')->value('status'));
        $this->assertFalse($this->faceService()->hasPassed(Member::find(1)));
        $this->expectException(GlobalException::class);
        $this->expectExceptionMessage('请先完成人脸认证');
        $this->faceService()->ensureWithdrawAllowed(Member::find(1));
    }

    public function testRevokingRealnameAlsoRevokesFaceVerification(): void
    {
        DB::table('member')->update(['withdraw_face_verified_at' => '2026-11-10 01:02:03']);
        DB::table('member_realname')->insert(['member_id' => 1, 'status' => 2]);

        $this->app->make(MemberService::class)->update(['id' => 1, 'is_realname' => 0, 'face_verified' => 0]);

        $this->assertNull(DB::table('member')->value('withdraw_face_verified_at'));
        $this->assertSame(3, DB::table('member_realname')->value('status'));
    }

    public function testUnrelatedEditsPreserveFaceVerification(): void
    {
        DB::table('member')->update(['withdraw_face_verified_at' => '2026-11-10 01:02:03']);

        $this->app->make(MemberService::class)->update(['id' => 1, 'status' => 2]);

        $this->assertSame('2026-11-10 01:02:03', DB::table('member')->value('withdraw_face_verified_at'));
    }

    public function testFaceApprovalRequiresRealnameVerification(): void
    {
        DB::table('member')->update(['is_realname' => 0]);

        $this->expectException(GlobalException::class);
        $this->expectExceptionMessage('请先将实名认证设置为已认证');
        $this->app->make(MemberService::class)->update(['id' => 1, 'face_verified' => 1]);
    }

    public function testApprovedMembersCanBindAndChangeAlipayWithoutAnotherFaceCheck(): void
    {
        $cachedMember = Member::find(1);
        $this->app->make(MemberService::class)->update(['id' => 1, 'face_verified' => 1]);
        request()->merge(['member' => $cachedMember]);
        $this->app->instance(MemberFaceVerifyService::class, $this->faceService());
        $auth = $this->authService();
        $auth->setAliAccount(['ali_account' => 'first@example.test']);
        $auth->setAliAccount(['ali_account' => 'second@example.test']);

        $this->assertSame('second@example.test', DB::table('member')->value('ali_account'));
        $this->assertSame('测试会员', DB::table('member')->value('ali_name'));
        $this->assertNull(Cache::get('member:1'));
    }

    public function testHistoricalPassedFaceRecordsRemainValidForAlipayBinding(): void
    {
        DB::table('member_face_verify_record')->insert([
            'member_id' => 1, 'scene' => 'alipay_bind', 'status' => 2, 'verified_at' => '2026-01-01 01:02:03',
        ]);
        request()->merge(['member' => Member::find(1)]);
        $this->app->instance(MemberFaceVerifyService::class, $this->faceService());

        $this->authService()->setAliAccount(['ali_account' => 'verified@example.test']);

        $this->assertSame('verified@example.test', DB::table('member')->value('ali_account'));
    }

    public function testMembersWithoutFaceVerificationCannotBindAlipay(): void
    {
        request()->merge(['member' => Member::find(1)]);
        $this->app->instance(MemberFaceVerifyService::class, $this->faceService());

        $this->expectException(GlobalException::class);
        $this->expectExceptionMessage('请先完成人脸识别验证');
        $this->authService()->setAliAccount(['ali_account' => 'unverified@example.test']);
    }

    public function testSuccessfulAlipayFaceVerificationPersistsTheSharedVerificationState(): void
    {
        $id = DB::table('member_face_verify_record')->insertGetId([
            'member_id' => 1, 'scene' => 'alipay_bind', 'status' => 1, 'certify_id' => 'test-certify-id',
        ]);
        $provider = Mockery::mock(AliyunFaceVerifyUtil::class);
        $provider->shouldReceive('describeFaceVerify')->once()->with('test-certify-id')->andReturn([
            'passed' => true, 'request_id' => 'test-request', 'code' => '200', 'raw' => [],
        ]);

        $result = $this->faceService($provider)->result(Member::find(1), ['record_id' => $id, 'scene' => 'alipay_bind']);

        $this->assertTrue($result['passed']);
        $this->assertTrue($result['status']['verified']);
        $this->assertNotNull(DB::table('member')->value('withdraw_face_verified_at'));
    }

    private function authService(): AuthService
    {
        return new AuthService(new MemberThird(), new MemberRealname(), new Member(), new MemberLevel(), Mockery::mock(SmsUtil::class));
    }

    private function faceService(?AliyunFaceVerifyUtil $provider = null): MemberFaceVerifyService
    {
        $service = Mockery::mock(MemberFaceVerifyService::class, [
            new MemberFaceVerifyRecord(), $provider ?? Mockery::mock(AliyunFaceVerifyUtil::class),
        ])->makePartial()->shouldAllowMockingProtectedMethods();
        $service->shouldReceive('isEnabled')->andReturn(true);
        $service->shouldReceive('failLimit')->andReturn(3);

        return $service;
    }
}
