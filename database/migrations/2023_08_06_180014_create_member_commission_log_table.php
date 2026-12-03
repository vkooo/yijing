<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberCommissionLogTable extends Migration
{
    protected $table = "member_commission_log";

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
                $table->tinyInteger('action')->index()->default(0)->comment("奖励类型");
                $table->integer('level_id')->default(0)->comment("用户当前等级id");
                $table->bigInteger('source_id')->index()->nullable()->comment("来源用户id");
                $table->bigInteger('order_id')->index()->default(0)->comment("关联订单id");
                $table->tinyInteger('type')->default(0)->comment("1增2减");
                $table->decimal('money', 10, 4)->default(0)->comment("变更佣金");
                $table->decimal('before', 10,4)->default(0)->comment("变更前佣金");
                $table->decimal('after', 10,4)->default(0)->comment("变更后佣金");
                $table->string('memo')->nullable()->comment("备注");

                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '会员佣金变动表'");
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
