<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Image;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = Article::factory(15)->create();

        $articles->each(function($article) {
            Image::factory(4)->create([
                'imageable_id' => $article->id,
                'imageable_type' => Article::class,
            ]);
        });
    }
}
