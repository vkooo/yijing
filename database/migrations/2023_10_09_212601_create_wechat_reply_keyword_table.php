<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWechatReplyKeywordTable extends Migration
{
    protected $table = "wechat_reply_keyword";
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
                $table->string("keyword", 20)->index()->comment("关键词");
                $table->enum("type", ["image", "text", "voice", "video", "news"])->default("text")->comment("消息类型");
                $table->text('data')->comment("内容");
                $table->tinyInteger('status')->default(1)->comment('状态');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '微信关键词回复'");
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
