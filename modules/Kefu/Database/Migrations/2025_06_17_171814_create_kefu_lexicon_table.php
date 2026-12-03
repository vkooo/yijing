<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKefuLexiconTable extends Migration
{
    protected $table = "kefu_lexicon";

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable($this->table)) {
            Schema::create($this->table, function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('category_id')->comment("所属分类")->default(0);
                $table->string('name')->comment("标题")->nullable();
                $table->text('content')->comment("内容")->nullable();
                $table->integer('sort')->default(0)->comment('排序越大越往前')->index();
                $table->tinyInteger('status')->default(1)->comment("1正常 2冻结");

                $table->softDeletes();
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);

                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '客服表'");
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
