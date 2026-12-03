<?php

use Illuminate\Database\Seeder;

class MemberLevelTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('member_level')->truncate();
        \App\Models\Member\MemberLevel::create([
            'name' => '默认等级',
            'level' => 1,
            'status' => 1,
        ]);


        dump('会员等级添加 success');
    }
}
