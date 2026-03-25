<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // 指定ユーザー作成（既にあれば取得）
        $user = User::firstOrCreate(
            ['email' => 'tarosamurai@example.com'],
            [
                'name' => '侍',
                'password' => Hash::make('12345678'),
            ]
        );

        // 投稿5件作成（そのユーザーに紐づけ）
        Post::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);
    }
}