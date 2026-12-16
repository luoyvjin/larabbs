<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // 生成 10 个用户
        User::factory()->count(10)->create();

        // 单独处理第一个用户，方便登录测试（密码为 password）
        $user = User::find(1);
        $user->name = 'Summer';
        $user->email = 'summer@example.com';
        $user->avatar = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200">'
            . '<rect width="200" height="200" fill="#5b8def"/>'
            . '<text x="50%" y="52%" font-size="100" text-anchor="middle" dominant-baseline="middle" fill="#ffffff" font-family="Arial">S</text>'
            . '</svg>'
        );
        $user->save();

        // 初始化用户角色，将 1 号用户指派为『站长』
        $user->assignRole('Founder');

        // 将 2 号用户指派为『管理员』
        $user = User::find(2);
        $user->assignRole('Maintainer');
    }
}
