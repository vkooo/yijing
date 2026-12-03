<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMemberCommission extends Migration
{
    protected $table = "member";

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable($this->table)) {
            Schema::table($this->table, function (Blueprint $table) {
                if (!Schema::hasColumn($this->table, 'is_agent')) {
                    $table->tinyInteger('is_agent')
                        ->default(0)
                        ->comment('1是分销商');

                }
                if (!Schema::hasColumn($this->table, 'agent_level_id')) {
                    $table->integer('agent_level_id')
                        ->default(0)
                        ->comment("分销商等级");
                }

                if (!Schema::hasColumn($this->table, 'agent_time')) {
                    $table->timestamp('agent_time')
                        ->nullable()
                        ->comment("成为分销商时间");
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('', function (Blueprint $table) {

        });
    }
}
