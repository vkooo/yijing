<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberMoneyLogTable extends Migration
{
    protected $table = "member_money_log";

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
                $table->bigInteger('member_id')->index()->nullable();
                $table->tinyInteger('action')->index()->default(0)->comment("操作类型");
                $table->bigInteger('order_id')->index()->default(0)->comment("关联订单id");
                $table->tinyInteger('type')->default(0)->comment("1增2减");
                $table->decimal('money', 10,4)->default(0)->comment("变更金额");
                $table->decimal('before', 10,4)->default(0)->comment("变更前金额");
                $table->decimal('after', 10,4)->default(0)->comment("变更后金额");
                $table->string('memo')->nullable()->comment("备注");

                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '会员积分变动表'");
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
