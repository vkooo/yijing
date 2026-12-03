<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMembersTable extends Migration
{
    protected $table = "member";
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
                $table->string('avatar')->nullable();
                $table->tinyInteger('platform')->default(0)->comment("通过方式注册0注册 1为公众号 2为微信小程序 3微信app	");
                $table->integer('level_id')->default(1)->comment("会员等级");

                $table->tinyInteger('subscribe')->default(0)->comment("是否关注微信公众号 1关注");
                $table->string('code', 6)->index()->unique()->comment("邀请码");
                $table->integer('parent_id')->default(0)->index()->comment("上级用户");
                $table->string('nickname')->nullable();
                $table->string('initial')->comment("首字母")->nullable();
                $table->string('pinyin')->comment("拼音")->nullable();

                $table->tinyInteger('is_realname')->default(0)->comment("1已实名认证");
                $table->string('realname')->nullable();
                $table->string('id_card',20)->nullable();
                $table->timestamp('withdraw_face_verified_at')->nullable()->comment('人脸认证通过时间');
                $table->string('email',100)->index()->nullable()->comment("email");
                $table->string('account',20)->index()->nullable()->comment("账号");
                $table->string('mobile',11)->index()->nullable();
                $table->string('password')->nullable();
                $table->decimal('score', 10, 2)->default(0)->comment('积分');
                $table->decimal('money', 10, 2)->default(0)->comment('余额');
                $table->decimal('commission', 10, 2)->default(0)->comment('佣金');

                $table->tinyInteger('sex')->default(0)->comment('1男2女');

                $table->date('birthday')->nullable()->comment('出生日期');


                $table->string('ali_name',100)->nullable()->comment("支付宝姓名");
                $table->string('ali_account',100)->nullable()->comment("支付宝账号");


                $table->integer('province_code')->default(0)->comment('省');
                $table->integer('city_code')->comment('市')->default(0);
                $table->integer('area_code')->comment('区(县)')->default(0);
                $table->integer('street_code')->comment('街道(镇)')->default(0);
                $table->string('address_info', 255)->nullable()->comment('具体地址');
                $table->decimal('latitude', 10, 7)->nullable()->comment('地图纬度');
                $table->decimal('longitude', 10, 7)->nullable()->comment('地图经度');


                $table->tinyInteger('status')->default(1)->comment("1正常 2冻结");
                $table->softDeletes();
                $table->string('description')->nullable();
                $table->integer('create_id')->default(0);
                $table->integer('update_id')->default(0);

                $table->timestamps();
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '用户表'");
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
