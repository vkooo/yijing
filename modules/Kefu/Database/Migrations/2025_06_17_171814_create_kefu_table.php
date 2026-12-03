<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKefuTable extends Migration
{
    protected $table = "kefu";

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
                $table->string('name')->comment("客服昵称")->nullable();
                $table->string('avatar')->nullable();
                $table->string('account')->index()->unique()->comment("登录账户");
                $table->string('password')->comment("密码");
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
