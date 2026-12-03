<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAttachment extends Migration
{
    protected $table = "attachment";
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
                $table->integer('category_id')->default(0)->index();
                $table->string('name')->comment("文件名称")->nullable();
                $table->string('pinyin')->comment("拼音")->nullable();
                $table->string('url')->comment("文件路径")->nullable();
                $table->string('thumb')->comment('图片压缩图或视频首帧路径')->nullable();
                $table->tinyInteger('storage')->comment("存储方式 1本地 2oss")->nullable();
                $table->tinyInteger('fileType')->comment("文件类型 1图片")->nullable();
                $table->string('md5')->index();
                $table->decimal('size', 10, 2)->default(0)->comment("文件大小");

                $table->integer('width')->default(0)->comment("宽");
                $table->integer('height')->default(0)->comment("高");
                $table->integer('duration')->default(0)->comment("时长");

                $table->integer('sort')->default(0);
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '文件信息'");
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
