<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Novels',
                'description' => 'Popular Arabic and international classic and modern novels.',
            ],
            [
                'name'        => 'Programming',
                'description' => 'Books and references on software engineering, web development, and algorithms.',
            ],
            [
                'name'        => 'Self Development',
                'description' => 'Practical guides for building habits, productivity, and personal growth.',
            ],
            [
                'name'        => 'History & Thought',
                'description' => 'Books exploring Arab and world history and human thought.',
            ],
            [
                'name'        => 'Science',
                'description' => 'Simplified science books about space, physics, and modern discoveries.',
            ],
            [
                'name'        =>'Religious',
                'description' =>'It encompasses works that take doctrine, rituals, spiritual struggle, or religious history as a central focus or primary backdrop for the development of characters and events.'
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
