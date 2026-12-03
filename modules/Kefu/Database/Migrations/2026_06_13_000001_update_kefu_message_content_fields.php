<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateKefuMessageContentFields extends Migration
{
    protected $relationsTable = "kefu_member_relations";
    protected $messagesTable = "kefu_messages";

    public function up()
    {
        if (Schema::hasTable($this->relationsTable)) {
            Schema::table($this->relationsTable, function (Blueprint $table) {
                if (!Schema::hasColumn($this->relationsTable, "content_type")) {
                    $table->tinyInteger("content_type")
                        ->default(1)
                        ->after("content")
                        ->comment("发送类型 1文本 2图片 3图文");
                }
            });

            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->relationsTable}` MODIFY `content` TEXT NULL COMMENT '消息'");
        }

        if (Schema::hasTable($this->messagesTable)) {
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->messagesTable}` MODIFY `content` TEXT NULL COMMENT '消息'");
        }
    }

    public function down()
    {
        if (Schema::hasTable($this->relationsTable) && Schema::hasColumn($this->relationsTable, "content_type")) {
            Schema::table($this->relationsTable, function (Blueprint $table) {
                $table->dropColumn("content_type");
            });
        }
    }
}
