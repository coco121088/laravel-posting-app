<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $user = User::updateOrCreate(
            ['email' => 'coco1210@ymail.ne.jp'],
            [
                'id' => 3,
                'name' => '矢野 琴々渚',
                'password' => bcrypt('12345678'),
            ]
        );

        Post::factory()->count(5)->create([
            'user_id' => $user->id
        ]);
    }
}