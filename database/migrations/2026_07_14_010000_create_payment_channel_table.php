<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentChannelTable extends Migration
{
    public function up()
    {
        Schema::create('payment_channel', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->comment('前台显示名称');
            $table->string('provider', 32)->index()->comment('alipay/wxpay');
            $table->string('icon')->nullable();
            $table->string('description')->nullable();
            $table->text('config')->comment('支付通道配置');
            $table->tinyInteger('status')->default(1)->index();
            $table->integer('sort')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('charge_record', function (Blueprint $table) {
            $table->unsignedInteger('payment_channel_id')->nullable()->index()->after('provider');
        });
    }

    public function down()
    {
        Schema::table('charge_record', function (Blueprint $table) {
            $table->dropColumn('payment_channel_id');
        });
        Schema::dropIfExists('payment_channel');
    }
}
