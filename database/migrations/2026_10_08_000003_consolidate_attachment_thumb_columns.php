<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConsolidateAttachmentThumbColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('attachment', 'thumb')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->string('thumb')->nullable()->after('url')->comment('图片压缩图或视频首帧路径');
            });
        }

        if (Schema::hasColumn('attachment', 'thumb_path')) {
            DB::table('attachment')->whereNotNull('thumb_path')->update([
                'thumb' => DB::raw('thumb_path'),
            ]);
        }
        if (Schema::hasColumn('attachment', 'cover_url')) {
            DB::table('attachment')
                ->whereNull('thumb')
                ->whereNotNull('cover_url')
                ->update(['thumb' => DB::raw('cover_url')]);
        }

        $dropColumns = [];
        if (Schema::hasColumn('attachment', 'thumb_path')) {
            $dropColumns[] = 'thumb_path';
        }
        if (Schema::hasColumn('attachment', 'cover_url')) {
            $dropColumns[] = 'cover_url';
        }
        if (!empty($dropColumns)) {
            Schema::table('attachment', function (Blueprint $table) use ($dropColumns) {
                $table->dropColumn($dropColumns);
            });
        }
    }

    public function down()
    {
        if (!Schema::hasColumn('attachment', 'cover_url')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->string('cover_url')->nullable()->after('url');
            });
        }
        if (!Schema::hasColumn('attachment', 'thumb_path')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->string('thumb_path')->nullable()->after('cover_url');
            });
        }

        DB::table('attachment')->where('fileType', 1)->update(['thumb_path' => DB::raw('thumb')]);
        DB::table('attachment')->where('fileType', 2)->update(['cover_url' => DB::raw('thumb')]);

        if (Schema::hasColumn('attachment', 'thumb')) {
            Schema::table('attachment', function (Blueprint $table) {
                $table->dropColumn('thumb');
            });
        }
    }
}
