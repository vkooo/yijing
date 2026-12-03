<?php

namespace Tests\Unit;

use App\Events\MemberRegistered;
use App\Listeners\MemberRegistered\HandleRegistrationInit;
use App\Models\Attachment\Attachment;
use App\Models\Member\Member;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PinyinCompatibilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'pinyin_testing',
            'database.connections.pinyin_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
        ]);
        Schema::create('attachment', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('pinyin')->nullable();
            $table->timestamps();
        });
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->string('nickname')->nullable();
            $table->string('initial')->nullable();
            $table->string('pinyin')->nullable();
            $table->string('password')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
        DB::table('member')->insert(['id' => 1, 'nickname' => '张三', 'password' => 'test-password']);
    }

    protected function tearDown(): void
    {
        DB::disconnect('pinyin_testing');
        parent::tearDown();
    }

    public function testAttachmentCreationStoresPlainPinyinAsAString(): void
    {
        $attachment = Attachment::create(['name' => '测试图片']);

        $this->assertSame('ce shi tu pian', $attachment->pinyin);
        $this->assertSame('ce shi tu pian', DB::table('attachment')->value('pinyin'));
    }

    public function testNicknameChangesStorePinyinAndInitialWithoutACollection(): void
    {
        $member = Member::find(1);
        $member->update(['nickname' => '李四']);

        $this->assertSame('L', $member->initial);
        $this->assertSame('li si', $member->pinyin);
        $this->assertSame('li si', DB::table('member')->value('pinyin'));
    }

    public function testRegistrationInitializationUsesTheInstalledPinyinApi(): void
    {
        File::shouldReceive('exists')->once()->with('member/invitation/1.png')->andReturn(true);

        $this->assertTrue((new HandleRegistrationInit())->handle(new MemberRegistered(Member::find(1))));
        $this->assertSame('Z', DB::table('member')->value('initial'));
        $this->assertSame('zhang san', DB::table('member')->value('pinyin'));
    }

    public function testUnrelatedMemberEditsKeepExistingPinyin(): void
    {
        DB::table('member')->update(['pinyin' => 'existing pinyin', 'initial' => 'E']);

        Member::find(1)->update(['status' => 2]);

        $this->assertSame('existing pinyin', DB::table('member')->value('pinyin'));
        $this->assertSame('E', DB::table('member')->value('initial'));
    }
}
