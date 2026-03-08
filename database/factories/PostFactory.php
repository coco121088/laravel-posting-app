<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition()
    {
        $faker = \Faker\Factory::create('ja_JP');

        return [
            'title'   => $faker->realText(20),   // タイトル 20文字前後
            'content' => $faker->realText(100),  // 本文 100文字前後
            // user_idはSeeder側でセット
        ];
    }
}