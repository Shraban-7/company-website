<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $this->saveTags();

        $this->saveCategories();

        for ($i = 0; $i < 20; $i++) {

            $category = BlogCategory::inRandomOrder()->first();

            $title = $slug = fake()->text(80);

            $blog = Blog::create([
                'user_id' => 2,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => str_slug($slug),
                'short_description' => fake()->text(100),
                'body' => fake()->text(1000),
                'views' => rand(1, 1000),
                'show_top' => rand(0, 1),
            ]);

            $tags = BlogTag::inRandomOrder()->limit(rand(2, 5))->get();

            foreach ($tags as $tag) {
                DB::table('blog_tag')->insert([
                    'blog_id' => $blog->id,
                    'tag_id' => $tag->id,
                ]);

                $tag->increment('total_blogs');
            }

            $category->increment('total_blogs');
        }
    }

    private function saveCategories()
    {
        $categories = [
            'Web Development', 'App Development', 'Laravel', 'Flutter', 'Blockchain',
        ];

        foreach ($categories as $category) {
            BlogCategory::create(['name' => $category, 'slug' => str_slug($category)]);
        }
    }

    private function saveTags()
    {
        $tags = [
            'php', 'react js', 'vue js', 'Web Development', 'App Development', 'Laravel', 'Flutter', 'Blockchain',
        ];

        foreach ($tags as $tag) {
            BlogTag::create(['name' => str_slug(strtolower($tag))]);
        }
    }
}
