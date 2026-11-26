<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            [
                'name' => 'PHP',
                'slug' => 'php',
                'description' => 'Ngôn ngữ lập trình PHP'
            ],
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'Framework phát triển web Laravel'
            ],
            [
                'name' => 'JavaScript',
                'slug' => 'javascript',
                'description' => 'Ngôn ngữ lập trình JavaScript'
            ],
            [
                'name' => 'HTML CSS',
                'slug' => 'html-css',
                'description' => 'Ngôn ngữ đánh dấu và định dạng giao diện'
            ],
            [
                'name' => 'MySQL',
                'slug' => 'mysql',
                'description' => 'Hệ quản trị cơ sở dữ liệu MySQL'
            ],
            [
                'name' => 'Python',
                'slug' => 'python',
                'description' => 'Ngôn ngữ lập trình Python'
            ],
            [
                'name' => 'Công nghệ',
                'slug' => 'cong-nghe',
                'description' => 'Các kiến thức về công nghệ'
            ],
            [
                'name' => 'Kinh nghiệm học tập',
                'slug' => 'kinh-nghiem-hoc-tap',
                'description' => 'Chia sẻ kinh nghiệm học tập'
            ],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['slug' => $tag['slug']],
                $tag
            );
        }
    }
}
