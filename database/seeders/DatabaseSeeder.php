<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. ユーザーを5人作成
        $user = User::firstOrCreate(
            ['email' => 'coco1210@ymail.ne.jp'], // すでに存在すれば取得
            [
                'name' => '矢野　琴々渚',
                'password' => bcrypt('12345678'), // 適当なパスワード
            ] 
             );
        // 2. 投稿を5件作成（user_idは存在するユーザーからランダムに選ぶ）
        Post::factory()->count(5)->create([
            'user_id' => function() use ($user) {
                return $user->id;
            }
        ]);
    }
}