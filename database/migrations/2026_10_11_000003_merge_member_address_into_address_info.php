<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MergeMemberAddressIntoAddressInfo extends Migration
{
    protected $table = 'member';

    public function up()
    {
        if (!Schema::hasColumn($this->table, 'address')) {
            return;
        }

        DB::table($this->table)
            ->select(['id', 'address', 'address_info'])
            ->whereNotNull('address')
            ->where('address', '<>', '')
            ->orderBy('id')
            ->chunkById(200, function ($members) {
                foreach ($members as $member) {
                    if (trim((string)$member->address_info) !== '') {
                        continue;
                    }
                    DB::table($this->table)
                        ->where('id', $member->id)
                        ->update(['address_info' => $member->address]);
                }
            }, 'id');

        Schema::table($this->table, function (Blueprint $table) {
            $table->dropColumn('address');
        });
    }

    public function down()
    {
        // address 是短暂出现过的重复字段，回滚时不再恢复。
    }
}
