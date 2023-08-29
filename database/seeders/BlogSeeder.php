<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 10; $i++) {
            $title = $faker->sentence(5);
            $slug = Str::slug($title);
            $description = $faker->paragraphs(5, true);
            $blogImage = "blog" . mt_rand(1, 5) . ".jpg";
            $categoryId = mt_rand(1, 5);
            $postedBy = 1;
            $videoLink = "https://youtu.be/NMx4ZEIYPzc?si=UQhprZH418g40ggw";

            Blog::create([
                'blog_title' => $title,
                'blog_slug' => $slug,
                'description' => $description,
                'blog_image' => $blogImage,
                'blog_category_id' => $categoryId,
                'posted_by' => $postedBy,
                'link_video' => $videoLink,
            ]);
        }
    }
}
