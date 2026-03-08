<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // ユーザーを1件作成
        $user = User::factory()->create();

        // 作成したユーザーに紐付く投稿を5件作成
        Post::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);
    }
}