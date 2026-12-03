<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKefuMessagesTable extends Migration
{
    protected $table = "kefu_messages";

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
                $table->string('session_id', 100)->index()->comment("会话唯一标识");
                $table->tinyInteger('sender_type')
                    ->index()
                    ->default(2)
                    ->comment("发送者类型 1客服 2用户");

                $table->tinyInteger('content_type')->default(1)->comment("发送类型 1文本 2图片 3图文");
                $table->bigInteger('member_id')->index()->comment("用户id");
                $table->bigInteger('kefu_id')->index()->comment("客服id");
                $table->text('content')->nullable()->comment("消息");
                $table->tinyInteger('is_read')->default(0)->comment('是否已读');

                $table->softDeletes();
                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '消息记录表'");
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
