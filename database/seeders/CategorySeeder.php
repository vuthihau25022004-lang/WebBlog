<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Công nghệ',
                'slug' => 'cong-nghe',
                'description' => 'Tin tức và kiến thức công nghệ'
            ],
            [
                'name' => 'Lập trình',
                'slug' => 'lap-trinh',
                'description' => 'Chia sẻ kiến thức lập trình'
            ],
            [
                'name' => 'Đời sống',
                'slug' => 'doi-song',
                'description' => 'Những câu chuyện cuộc sống'
            ],
            [
                'name' => 'Học tập',
                'slug' => 'hoc-tap',
                'description' => 'Kinh nghiệm và phương pháp học tập'
            ],
            [
                'name' => 'Giải trí',
                'slug' => 'giai-tri',
                'description' => 'Tin tức giải trí và thư giãn'
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
