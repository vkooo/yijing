<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFilesTable extends Migration
{
    protected $table = "files";

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable($this->table)) {
            Schema::create($this->table, function (Blueprint $table) {
                $table->increments('file_id')->comment('文件id');
                $table->integer('create_id')->default(0)->comment('创建id');
                $table->string('url')->comment('文件地址');
                $table->string('fileType')->nullable()->comment('文件类型');
                $table->string('type')->nullable()->comment('类型');
                $table ->string('name')->nullable()->comment('文件名');
                $table ->string('ext')->nullable()->comment('文件扩展名');
                $table->string('md5')->nullable()->unique()->comment('文件md5');
                $table->integer('size')->default(0)->comment('文件大小');
                $table->string('storage')->default('local')->comment('存储方式');
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '文件管理'");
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
