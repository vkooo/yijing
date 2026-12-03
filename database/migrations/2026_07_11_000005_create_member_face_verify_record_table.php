<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMemberFaceVerifyRecordTable extends Migration
{
    protected $table = 'member_face_verify_record';

    public function up()
    {
        if (!Schema::hasTable($this->table)) {
            Schema::create($this->table, function (Blueprint $table) {
                $table->increments('id');
                $table->bigInteger('member_id')->index()->comment('用户ID');
                $table->string('scene', 30)->default('withdraw')->index()->comment('认证场景');
                $table->string('certify_id')->nullable()->unique()->comment('阿里云认证ID');
                $table->tinyInteger('status')->default(1)->index()->comment('1认证中 2通过 3失败 4取消');
                $table->string('request_id')->nullable()->comment('阿里云请求ID');
                $table->string('result_code', 50)->nullable()->comment('认证结果码');
                $table->text('fail_reason')->nullable()->comment('失败原因');
                $table->text('raw_response')->nullable()->comment('认证结果JSON');
                $table->string('ip', 45)->nullable()->comment('IP');
                $table->string('user_agent')->nullable()->comment('User-Agent');
                $table->timestamp('verified_at')->nullable()->comment('通过时间');
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '会员人脸认证记录'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table);
    }
}
