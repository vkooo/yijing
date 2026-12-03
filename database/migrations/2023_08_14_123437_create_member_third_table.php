<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberThirdTable extends Migration
{
    protected $table = "member_third";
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
                $table->bigInteger('member_id')->default(0)->comment("会员ID")->index();
                $table->tinyInteger('platform')->default(0)->comment("第三方应用 1为公众号 2为小程序")->index();
                $table->string('unionid')->nullable()->comment("第三方UNIONID");
                $table->string('openid')->nullable()->comment("第三方OPENID");
                $table->string('nickname')->nullable()->comment("第三方会员昵称");
                $table->string('avatar')->nullable()->comment("第三方头像");
                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '用户第三方登录表'");
        }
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
