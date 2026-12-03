<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberRealnameTable extends Migration
{
    protected $table = "member_realname";

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable($this->table)) {
            Schema::create($this->table, function (Blueprint $table) {
                $table->increments('id');
                $table->bigInteger('member_id')->index()->comment("用户id");
                $table->string('realname')->nullable()->comment("真实姓名");
                $table->string('idcard')->default(0)->comment('身份证号')->index();
                $table->string('front_card')->nullable()->comment('身份证正面');
                $table->string('back_card')->nullable()->comment('身份证反面');
                $table->string('remark')->nullable()->comment('原因');
                $table->string('mobile', 11)->nullable()->comment('预留手机号');

                $table->tinyInteger('status')->default(1)->comment('1待审核 2已审核 3驳回');
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '实名认证'");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists($this->table);
    }
}
