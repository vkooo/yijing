<?php

use App\Models\Auth\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('user')->truncate();
        DB::table('role')->truncate();
        DB::table('user_role')->truncate();

        User::create([
            'account' => 'vk666',
            'status' => 1,
            'password' => Hash::make('vk666'),
        ]);
        // 角色
        \DB::table('role')->insert([
            'name' => '超级管理员',
            'status' => 1,
        ]);

        // 用户对应的角色
        \DB::table('user_role')->insert([
            'user_id' => 1,
            'role_id' => 1,
        ]);

        dump('管理员添加 success');
    }
}
