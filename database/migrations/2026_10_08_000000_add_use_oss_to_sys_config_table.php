<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUseOssToSysConfigTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('sys_config', 'use_oss')) {
            Schema::table('sys_config', function (Blueprint $table) {
                $table->tinyInteger('use_oss')
                    ->default(0)
                    ->after('required')
                    ->comment('文件上传组件是否使用OSS：1是，0否');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('sys_config', 'use_oss')) {
            Schema::table('sys_config', function (Blueprint $table) {
                $table->dropColumn('use_oss');
            });
        }
    }
}
