<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAttachmentCategory extends Migration
{
    protected $table = "attachment_category";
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
                $table->integer('pid')->default(0)->index();
                $table->string('name')->comment("分类名称")->nullable();
                $table->integer('sort')->default(0);
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '文件分类'");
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
