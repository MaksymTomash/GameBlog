<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Category, Tag, Post};
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Категорії
        $categories = collect(['Новини','Огляди','Гіди','Анонси'])->map(function ($name) {
            return Category::create([
                'name' => $name,
                'slug' => Str::slug($name)
            ]);
        });

        // Теги
        $tags = collect(['FPS','RPG','Стратегії','Інді','VR'])->map(function ($name) {
            return Tag::create([
                'name' => $name,
                'slug' => Str::slug($name)
            ]);
        });

        // Користувач
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'is_admin' => true
        ]);

        // Пости
        Post::factory(15)->create([
            'user_id' => $user->id,
        ])->each(function (Post $post) use ($categories, $tags) {
            $post->category_id = $categories->random()->id;
            $post->save();
            $post->tags()->attach($tags->random(rand(1,3))->pluck('id'));
        });
    }
}
