<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWithdrawRecordTable extends Migration
{
    protected $table = "withdraw_record";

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
                $table->string('order_sn')->index()->comment("提现订单");
                $table->bigInteger('withdraw_rule_id')->index()->nullable()->comment("提现id");
                $table->integer('bank_id')->index()->nullable()->comment("银行id");
                $table->bigInteger('member_id')->index()->comment("用户id");
                $table->tinyInteger('method')->index()->default(1)->comment("类型 1支付宝 2银行卡");

                $table->decimal('real_amount', 10, 2)->nullable()->comment('提现金额');
                $table->decimal('amount', 10, 2)->nullable()->comment('到账金额');
                $table->decimal('withdraw_fee', 10, 2)->default(0)->comment('手续费比例');

                $table->string('username')->nullable()->comment('提现人');
                $table->string('ali_account')->nullable()->comment('支付宝号');

                $table->string('bank_card')->nullable()->comment('银行卡号');
                $table->string('bank_branch')->nullable()->comment('银行支行');
                $table->string('bank_name')->nullable()->comment('银行名称');

                $table->tinyInteger('status')->default(1)->comment('1待审核 2已打款 3已驳回');
                $table->string('remark')->nullable()->comment('原因');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->timestamp('handle_at')->nullable()->comment('处理时间');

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
