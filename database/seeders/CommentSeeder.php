<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 30 bình luận mẫu
        Comment::factory()->count(30)->create();
    }
}
