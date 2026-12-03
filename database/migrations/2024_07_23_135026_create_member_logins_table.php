<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberLoginsTable extends Migration
{
    protected $table = "member_logins";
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
                $table->bigInteger('member_id')->index()->comment("用户id");
                $table->string('ip')->comment("登录ip");
                $table->text('ua')->comment("登录的ua");
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '用户登陆日志'");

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
