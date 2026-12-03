<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserTable extends Migration
{
    protected $table = "user";
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable($this->table)){
            Schema::create($this->table, function (Blueprint $table) {
                $table->increments('id');
                $table->string('account')->unique();
                $table->string('avatar')->nullable()->comment("头像");
                $table->string('nickname')->nullable()->comment("昵称");
                $table->string('mobile', 11)->nullable();
                $table->string('email', 50)->nullable();
                $table->string('password');
                $table->tinyInteger('status')->default(1)->comment("1正常 2冻结");
                $table->string('desc', 200)->nullable()->comment("备注");
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);

                $table->softDeletes();
                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '管理表'");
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
