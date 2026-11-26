<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = fake()->sentence(6);
        $status = fake()->randomElement([
            'draft',
            'published',
            'scheduled',
        ]);

        return [
            'user_id' => User::query()
                ->inRandomOrder()
                ->value('id') ?? User::factory(),

            'category_id' => Category::query()
                ->inRandomOrder()
                ->value('id'),

            'title' => $title,

            'slug' => Str::slug($title) . '-' .
                fake()->unique()->numberBetween(1000, 999999),

            'excerpt' => fake()->text(200),

            'content' => fake()->paragraphs(5, true),

            'featured_image' => null,

            'status' => $status,

            'published_at' => $status === 'published'
                ? now()
                : ($status === 'scheduled'
                    ? now()->addDays(3)
                    : null),
        ];
    }
}
