<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            // Lấy bài viết đã tồn tại
            'post_id' => Post::query()
                ->inRandomOrder()
                ->value('id') ?? Post::factory(),

            // Lấy người dùng đã tồn tại
            'user_id' => User::query()
                ->inRandomOrder()
                ->value('id') ?? User::factory(),

            // Nội dung bình luận
            'content' => fake()->paragraph(),
        ];
    }
}
