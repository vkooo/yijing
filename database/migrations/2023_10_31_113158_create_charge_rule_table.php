<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChargeRuleTable extends Migration
{
    protected $table = "charge_rule";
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
                $table->string('title')->comment("标题");

                $table->decimal('price', 10, 2)->nullable()->comment('金额');
                $table->decimal('give_price', 10, 2)->nullable()->comment('赠送金额');
                $table->decimal('give_score', 10, 2)->nullable()->comment('赠送积分');

                $table->tinyInteger('is_back')->default(1)->comment("1不返 2按比例 3固定");
                $table->tinyInteger('back_ratio_price')->default(0)->comment('金额比例');
                $table->tinyInteger('back_ratio_score')->default(0)->comment('积分比例');

                $table->decimal('back_fixed_price', 10, 2)->nullable()->comment('固定佣金');
                $table->decimal('back_fixed_score', 10, 2)->nullable()->comment('固定积分');

                $table->integer('sort')->default(0)->comment('排序越大越往前')->index();
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '充值规则'");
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
