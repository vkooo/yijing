<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSettings extends Migration
{
    protected $table = "settings";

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
                $table->text('value')->nullable();
                $table->string('description')->nullable();
                $table->tinyInteger('status')->default(2)->comment('是否显示');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '配置表'");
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
