<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductCategoryTable extends Migration
{
    protected $table = "product_category";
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
                $table->integer('pid')->default(0)->comment("上级id");
                $table->string('name', 50)->comment("分类名称");
                $table->string('image')->nullable()->comment('封面图');
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->tinyInteger('sort')->default(0)->comment('排序 正序由小至大');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '商品分类'");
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
