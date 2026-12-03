<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRoleModuleTable extends Migration
{
    protected $table = "role_module";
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
                $table->integer('role_id')->index()->comment("角色");
                $table->string('perms')->comment("插件标识");
                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '角色插件'");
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
