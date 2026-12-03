<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCouponTable extends Migration
{
    protected $table = "coupon";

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
                $table->string('name')->nullable();
                $table->decimal('coupon_price', 10, 2)->default(0)->comment('面值');

                $table->tinyInteger('receive_type')->default(1)->comment("领取方式 1用户领取 2新用户自动发放 3系统赠送");
                $table->tinyInteger('type')->default(1)->comment('优惠劵类型 1通用券 2品类券 3商品券');
                $table->integer('product_id')->default(0)->comment('商品ID');

                $table->tinyInteger('threshold')->default(0)->comment('使用门槛 0代表无门槛');

                $table->tinyInteger('use_time_type')->default(0)->comment('使用时间 1天数 2时间段');
                $table->string('use_time_day')->nullable()->comment('使用天数');
                $table->string('start_use_time')->nullable()->comment('使用开始时间');
                $table->string('end_use_time')->nullable()->comment('使用结束时间');

                $table->tinyInteger('receive_time_type')->default(0)->comment('领取时间 0代表不限时');
                $table->string('start_receive_time')->nullable()->comment('领取时间开始时间');
                $table->string('end_receive_time')->nullable()->comment('领取时间结束时间');


                $table->integer('receive_limit')->default(0)->comment('用户领取数量 0代表不限制');
                $table->integer('total_count')->default(0)->comment('优惠券发布数量 0代表不限量');

                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '优惠券'");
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
