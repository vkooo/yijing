<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoverUrlToAttachmentTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('attachment', 'cover_url')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->string('cover_url')->nullable()->after('url')->comment('视频首帧封面路径');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('attachment', 'cover_url')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->dropColumn('cover_url');
            });
        }
    }
}
