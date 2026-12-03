<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddThumbPathToAttachmentTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('attachment', 'thumb_path')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->string('thumb_path')->nullable()->after('cover_url')->comment('图片压缩图路径');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('attachment', 'thumb_path')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->dropColumn('thumb_path');
            });
        }
    }
}
