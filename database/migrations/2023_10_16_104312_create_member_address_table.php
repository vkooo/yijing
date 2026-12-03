<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMemberAddressTable extends Migration
{
    protected $table = "member_address";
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
                $table->integer("member_id")->index()->comment("用户id");
                $table->string("realname", 20)->comment("姓名");
                $table->string("mobile", 11)->comment("手机号");

                $table->integer('province_code')->default(0)->comment('省');
                $table->integer('city_code')->comment('市')->default(0);
                $table->integer('area_code')->comment('区(县)')->default(0);
                $table->integer('street_code')->comment('街道(镇)')->default(0);
                $table->string('address_info', 255)->comment('具体地址');
                $table->tinyInteger('default')->default(0)->comment("是否默认地址，1为默认");

                $table->tinyInteger('status')->default(1)->comment('状态');
                $table->timestamps();
                $table->softDeletes();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '收货地址'");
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
