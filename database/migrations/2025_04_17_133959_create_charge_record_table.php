<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChargeRecordTable extends Migration
{
    protected $table = "charge_record";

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
                $table->string('order_sn')->index()->comment("充值订单");
                $table->string('provider')->comment("支付方式");
                $table->string('env')->comment("支付环境");

                $table->bigInteger('charge_rule_id')->index()->nullable()->comment("充值id");
                $table->bigInteger('member_id')->index()->comment("用户id");

                $table->decimal('price', 10, 2)->nullable()->comment('金额');
                $table->decimal('give_price', 10, 2)->nullable()->comment('赠送金额');
                $table->decimal('give_score', 10, 2)->nullable()->comment('赠送积分');
                $table->decimal('agent_price', 10, 2)->nullable()->comment('上级反佣');
                $table->decimal('agent_score', 10, 2)->nullable()->comment('上级反积分');
                $table->string('ip')->comment("ip");

                $table->tinyInteger('status')->default(1)->comment('1待支付 2已支付 3支付失败');
                $table->timestamp('pay_at')->nullable()->comment('支付时间');
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '充值记录'");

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
