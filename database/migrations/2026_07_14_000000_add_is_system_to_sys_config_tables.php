<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsSystemToSysConfigTables extends Migration
{
    public function up()
    {
        Schema::table('sys_config_category', function (Blueprint $table) {
            $table->tinyInteger('is_system')->default(0)->comment('1系统固定分类，不能删除')->after('status');
        });
        Schema::table('sys_config', function (Blueprint $table) {
            $table->tinyInteger('is_system')->default(0)->comment('1系统固定配置，不能删除')->after('status');
        });
    }

    public function down()
    {
        Schema::table('sys_config', function (Blueprint $table) {
            $table->dropColumn('is_system');
        });
        Schema::table('sys_config_category', function (Blueprint $table) {
            $table->dropColumn('is_system');
        });
    }
}
