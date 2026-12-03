<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserActionLogsTable extends Migration
{
    protected $table = "user_action_log";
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
                $table->string('title', 20)->nullable();
                $table->integer('user_id')->unsigned();
                $table->string('ip', 20)->nullable();
                $table->string('action', 100)->nullable()->comment('方法');
                $table->string('method', 20)->nullable()->comment('请求方式');
                $table->string('url')->nullable()->comment('url');
                $table->string('timing', 50)->comment('响应时长(秒)');
                $table->longText('params')->comment('参数')->nullable();
                $table->text('user_agent')->nullable()->comment('user_agent');
                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '操作记录表'");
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
