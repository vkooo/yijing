<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVerifyFieldsToMemberRealnameTable extends Migration
{
    protected $table = 'member_realname';

    public function up()
    {
        Schema::table($this->table, function (Blueprint $table) {
            if (!Schema::hasColumn($this->table, 'verify_provider')) {
                $table->string('verify_provider', 30)->nullable()->after('mobile')->comment('实名校验服务商');
            }
            if (!Schema::hasColumn($this->table, 'verify_request_id')) {
                $table->string('verify_request_id')->nullable()->after('verify_provider')->comment('实名校验请求ID');
            }
            if (!Schema::hasColumn($this->table, 'verify_code')) {
                $table->string('verify_code', 50)->nullable()->after('verify_request_id')->comment('实名校验结果码');
            }
            if (!Schema::hasColumn($this->table, 'verify_message')) {
                $table->string('verify_message')->nullable()->after('verify_code')->comment('实名校验结果说明');
            }
            if (!Schema::hasColumn($this->table, 'verify_raw_response')) {
                $table->text('verify_raw_response')->nullable()->after('verify_message')->comment('实名校验原始返回JSON');
            }
            if (!Schema::hasColumn($this->table, 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verify_raw_response')->comment('实名校验通过时间');
            }
        });
    }

    public function down()
    {
        Schema::table($this->table, function (Blueprint $table) {
            foreach (['verify_provider', 'verify_request_id', 'verify_code', 'verify_message', 'verify_raw_response', 'verified_at'] as $column) {
                if (Schema::hasColumn($this->table, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
