<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRoleTable extends Migration
{
    protected $table = "role";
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
                $table->string('name')->unique();
                $table->string('description')->nullable();
                $table->tinyInteger('status')->default(1)->comment("1启用 2禁用");
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);

                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '角色表'");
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
