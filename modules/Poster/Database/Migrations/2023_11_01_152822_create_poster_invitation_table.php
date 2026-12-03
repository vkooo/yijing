<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePosterInvitationTable extends Migration
{
    protected $table = "poster_invitation";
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
                $table->string('name')->comment("海报名称");
                $table->string('bg')->nullable()->comment("海报背景图");
                $table->integer('bg_width')->default(0)->comment("海报背景图宽");
                $table->integer('bg_height')->default(0)->comment("海报背景图高");
                $table->string('bg_color')->nullable()->comment("海报背景颜色");

                $table->tinyInteger('default')->default(1)->comment("2为默认");
                $table->text('items')->comment("海报内容");

                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '邀请海报'");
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
