<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberBankcardTable extends Migration
{
    protected $table = "member_bankcard";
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
                $table->integer('bankcard_id')->comment("银行卡id");

                $table->string('branch')->comment("收款银行支行");
                $table->string('code')->comment("请输入银行卡号");
                $table->string('realname')->comment("请输入收款户名");
                $table->tinyInteger('default')->default(0)->comment("1是默认账户");


                $table->integer('sort')->default(0)->comment('排序越大越往前')->index();
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');

                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '用户银行卡管理'");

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
