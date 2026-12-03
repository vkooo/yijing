<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductAttrValueTable extends Migration
{
    protected $table = "product_attr_value";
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

                $table->integer('product_id')->default(0)->comment("商品id");

                $table->string('sku')->comment('商品属性索引值')->index();
                $table->string('detail', 1000);

                $table->integer('stock')->default(0)->comment('商品库存');
                $table->integer('stock_warning')->default(0)->comment('库存预警');

                $table->integer('sales')->default(0)->comment('销量');

                $table->string('pic')->nullable()->comment('图片');
                $table->string('spec_no', 50)->nullable()->comment('规格编号');
                $table->string('barcode', 50)->nullable()->comment('商品条形码');

                $table->decimal('sell_price', 10, 2)->default(0)->comment('售价');
                $table->decimal('cost_price', 10, 2)->default(0)->comment('成本价');
                $table->decimal('market_price', 10, 2)->default(0)->comment('市场价');
                $table->string("svip_price")->nullable()->comment('会员价格');

                $table->decimal('weight',10 ,2)->default(0)->comment('重量');
                $table->decimal('volume',10 ,2)->default(0)->comment('体积');
                $table->integer('give_score')->default(0)->comment('赠送积分');


                $table->timestamps();
            });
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
