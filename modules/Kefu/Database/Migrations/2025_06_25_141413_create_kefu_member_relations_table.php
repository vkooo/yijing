<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKefuMemberRelationsTable extends Migration
{
    protected $table = "kefu_member_relations";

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
                $table->bigInteger('member_id')->index()->comment("用户id");
                $table->bigInteger('kefu_id')->index()->comment("客服id");
                $table->string('session_id', 100)->index()->unique()->comment("会话唯一标识");
                $table->text('content')->nullable()->comment("消息");
                $table->tinyInteger('content_type')->default(1)->comment("发送类型 1文本 2图片 3图文");
                $table->tinyInteger('status')->default(1)->comment("1已处理 2未处理");

                $table->softDeletes();
                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '客服-用户关系表'");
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
