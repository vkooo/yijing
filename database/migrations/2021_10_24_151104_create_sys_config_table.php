<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSysConfigTable extends Migration
{
    protected $table = "sys_config";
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
                $table->integer('category_id')->index();
                $table->string('name')->nullable();
                $table->string('key')->unique();
                $table->tinyInteger('type')->default(1)->comment('1=> "文本框",
            2=> "数字框",
            3=> "多行文本框",
            4=> "单选框",
            5=> "多选框",
            6=> "图片上传",
            7=> "多图片上传",
            8=> "文件上传",
            9=> "富文本编辑器",
            10=> "密码",
            11=> "分组",
            12=> "下拉框",
            13=> "地图选址",');
                $table->tinyInteger('required')->default(0)->comment('1必选 0不必选');
                $table->tinyInteger('use_oss')->default(0)->comment('文件上传组件是否使用OSS：1是，0否');
                $table->longText('value')->nullable()->comment("配置详情");
                $table->string('desc')->nullable();
                $table->text('options')->nullable()->comment("选择项");
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->tinyInteger('sort')->default(0)->comment('排序 正序由小至大');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '系统配置明细'");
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
