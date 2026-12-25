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
                'name'           => 'Novels',
                'name_ar'        => 'الروايات',
                'description'    => 'Arabic and translated novels across fantasy, drama, and literature.',
                'description_ar' => 'روايات عربية ومترجمة في الفانتازيا والدراما والأدب.',
            ],
            [
                'name'           => 'Programming',
                'name_ar'        => 'البرمجة',
                'description'    => 'Books about software engineering, algorithms, and backend/frontend development.',
                'description_ar' => 'كتب في هندسة البرمجيات والخوارزميات وتطوير التطبيقات والويب.',
            ],
            [
                'name'           => 'Self Development',
                'name_ar'        => 'تطوير الذات',
                'description'    => 'Practical books on habits, productivity, and personal growth.',
                'description_ar' => 'كتب عملية حول بناء العادات والإنتاجية وتطوير المهارات الشخصية.',
            ],
            [
                'name'           => 'History & Thought',
                'name_ar'        => 'التاريخ والفكر',
                'description'    => 'Books exploring civilizations, historical events, and human thought.',
                'description_ar' => 'كتب تستعرض الحضارات والأحداث التاريخية والفكر الإنساني.',
            ],
            [
                'name'           => 'Science',
                'name_ar'        => 'العلوم',
                'description'    => 'Simplified science books about space, physics, and modern discoveries.',
                'description_ar' => 'كتب علمية مبسّطة حول الفضاء والفيزياء والاكتشافات الحديثة.',
            ],
            [
                'name'           => 'Religious',
                'name_ar'        => 'الكتب الدينية',
                'description'    => 'Books covering faith, worship, prophetic biography, and Islamic history.',
                'description_ar' => 'كتب تتناول العقيدة والعبادات والسيرة النبوية والتاريخ الإسلامي.',
            ],
           /* [
                'name'        =>'Religious',
                'description' =>'It encompasses works that take doctrine, rituals, spiritual struggle, or religious history as a central focus or primary backdrop for the development of characters and events.'
            ],*/
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}