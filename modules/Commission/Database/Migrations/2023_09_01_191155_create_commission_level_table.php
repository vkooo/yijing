<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommissionLevelTable extends Migration
{

    protected $table = "commission_level";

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
                $table->string('name')->nullable();
                $table->integer('level')->unique();
                $table->tinyInteger('commission1')->default(0)->comment('1级佣金比例');
                $table->tinyInteger('commission2')->default(0)->comment('2级佣金比例');
                $table->tinyInteger('commission3')->default(0)->comment('3级佣金比例');
                $table->tinyInteger('status')->default(1)->comment('1启用 2禁用');
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '分销商等级'");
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
