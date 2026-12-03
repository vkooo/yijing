<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductTable extends Migration
{
    protected $table = "product";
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
                $table->integer('category_id')->default(0)->comment("分类id")->index();
                $table->string('name', 50)->comment("商品名称");

                $table->tinyInteger('spec_type')->default(0)->comment('1为多规格');

                $table->decimal('sell_price', 10, 2)->default(0)->comment('售价');
                $table->decimal('cost_price', 10, 2)->default(0)->comment('成本价');
                $table->decimal('market_price', 10, 2)->default(0)->comment('市场价');
                $table->string('svip_price')->nullable()->comment('会员价格');
                $table->tinyInteger('open_svip_price')->default(0)->comment('1为开启会员价格');


                $table->string('pic')->nullable()->comment('封面图');
                $table->text('pics')->nullable()->comment('轮播图');
                $table->string('subtitle', 100)->nullable()->comment('商品简介');
                $table->string('video')->nullable()->comment('商品视频');
                $table->string('unit_name', 2)->nullable()->comment('单位名称');

                $table->text('detail')->nullable()->comment('商品详情');

                $table->tinyInteger('commission_set')->default(0)->comment('分销设置 0不参与分销 1按分销等级 2价格比例 3固定金额 4分销送积分 5提成比例+积分 6提成金额+积分');
                $table->string('commissiondata1')->nullable()->comment('按分销等级');
                $table->string('commissiondata2')->nullable()->comment('按价格比例');
                $table->string('commissiondata3')->nullable()->comment('按固定金额');
                $table->string('commissiondata4')->nullable()->comment('按分销送积分');

                $table->integer('ficti')->default(0)->comment('虚拟销量');
                $table->integer('sales')->default(0)->comment('销量')->index();

                $table->integer('once_min_count')->default(1)->comment('起售数量 ');
                $table->integer('once_max_count')->default(0)->comment('每单限购 0为不限制');
                $table->integer('max_count')->default(0)->comment('每人限购 0为不限制');
                $table->integer('browse')->default(0)->comment('浏览量');
                $table->integer('reply_count')->default(0)->comment('评价数量');
                $table->integer('rate')->default(0)->comment('评价分数');


                $table->string('no_permission', 20)->default("您没有权限购买该商品")->comment('无权限提示');
                $table->string('no_permission_path')->nullable()->comment('无权限跳转链接');


                $table->string('show_condition_ids', 60)->nullable()->comment('显示条件');
                $table->string('buy_condition_ids', 60)->nullable()->comment('购买条件');
                $table->string('guarantee_ids', 60)->nullable()->comment('商品服务');
                $table->string('group_ids', 60)->nullable()->comment('商品分组');

                $table->string('product_no', 50)->nullable()->comment('商品编号');
                $table->string('barcode', 50)->nullable()->comment('商品条形码');

                $table->integer('stock')->default(0)->comment('商品库存');
                $table->integer('stock_warning')->default(0)->comment('库存预警');
                $table->integer('give_score')->default(0)->comment('赠送积分');


                $table->string('share_name', 50)->nullable()->comment('分享标题');
                $table->string('share_pic')->nullable()->comment('分享图标');
                $table->string('share_desc', 255)->nullable()->comment('分享描述');


                $table->tinyInteger('status')->default(1)->comment('1上架 2下架');
                $table->integer('sort')->default(0)->comment('排序越大越往前')->index();
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '商品列表'");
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
