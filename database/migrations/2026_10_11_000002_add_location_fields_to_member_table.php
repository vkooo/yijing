<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationFieldsToMemberTable extends Migration
{
    protected $table = 'member';

    public function up()
    {
        $addLatitude = !Schema::hasColumn($this->table, 'latitude');
        $addLongitude = !Schema::hasColumn($this->table, 'longitude');

        if (!$addLatitude && !$addLongitude) {
            return;
        }

        Schema::table($this->table, function (Blueprint $table) use ($addLatitude, $addLongitude) {
            if ($addLatitude) {
                $table->decimal('latitude', 10, 7)->nullable()->after('address_info')->comment('地图纬度');
            }
            if ($addLongitude) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude')->comment('地图经度');
            }
        });
    }

    public function down()
    {
        $columns = [];
        foreach (['latitude', 'longitude'] as $column) {
            if (Schema::hasColumn($this->table, $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {
            Schema::table($this->table, function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
}
