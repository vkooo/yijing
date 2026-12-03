<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateMemberTagsTable extends Migration
{
    protected $table = 'member_tags';

    public function up()
    {
        if (!Schema::hasTable($this->table)) {
            Schema::create($this->table, function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('member_id')->index()->comment('会员ID');
                $table->string('name', 50)->index()->comment('标签名称');
                $table->bigInteger('kefu_id')->nullable()->index()->comment('添加标签的客服ID');
                $table->timestamps();

                $table->unique(['member_id', 'name']);
            });
            DB::statement("ALTER TABLE `" . config('database.prefix') . "{$this->table}` comment '会员标签表'");
        }

        // 兼容短暂使用过 member.kefu_tags 字段的环境：先迁移旧数据，再移除旧字段。
        if (Schema::hasColumn('member', 'kefu_tags')) {
            DB::table('member')
                ->select(['id', 'kefu_tags'])
                ->whereNotNull('kefu_tags')
                ->where('kefu_tags', '<>', '')
                ->orderBy('id')
                ->chunkById(200, function ($members) {
                    foreach ($members as $member) {
                        $tags = json_decode((string)$member->kefu_tags, true);
                        if (!is_array($tags)) {
                            continue;
                        }

                        foreach (array_unique($tags) as $tag) {
                            $tag = trim((string)$tag);
                            if ($tag === '') {
                                continue;
                            }
                            DB::table($this->table)->updateOrInsert(
                                ['member_id' => $member->id, 'name' => $tag],
                                ['kefu_id' => null, 'updated_at' => now(), 'created_at' => now()]
                            );
                        }
                    }
                }, 'id');

            Schema::table('member', function (Blueprint $table) {
                $table->dropColumn('kefu_tags');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists($this->table);
    }
}
