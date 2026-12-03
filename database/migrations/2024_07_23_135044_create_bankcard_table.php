<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBankcardTable extends Migration
{
    protected $table = "bankcard";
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
                $table->string('name')->comment("银行卡名称");
                $table->string('desc')->nullable()->comment("银行卡描述");
                $table->string('icon')->nullable()->comment("银行卡图标");
                $table->string('bgColor')->nullable()->comment("背景颜色");

                $table->integer('sort')->default(0)->comment('排序越大越往前')->index();
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '银行卡'");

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
