<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMenuTable extends Migration
{
    protected $table = "menu";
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
                $table->string('title', 100)->nullable();
                $table->string('name', 100)->nullable();
                $table->integer('pid')->default(0);
                $table->string('icon')->nullable();
                $table->string('param')->nullable();
                $table->string('path')->nullable();
                $table->string('component')->nullable();
                $table->tinyInteger('type')->default(1)->comment('1是模块 2是菜单 3是节点');
                $table->string('perms')->nullable()->comment('权限标识');
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->tinyInteger('noCache')->default(1)->comment('1不缓存 0缓存');
                $table->tinyInteger('hidden')->default(0)->comment('1隐藏 0显示');
                $table->tinyInteger('isFrame')->default(0)->comment('1是 0否');
                $table->tinyInteger('sort')->default(0)->comment('排序 正序由小至大');
                $table->string('description')->nullable();
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);

                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '菜单表'");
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
