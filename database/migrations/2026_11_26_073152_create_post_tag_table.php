<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_tag', function (Blueprint $table) {
            $table->id();

            // Khóa ngoại bài viết
            $table->foreignId('post_id')
                  ->constrained('posts')
                  ->cascadeOnDelete();

            // Khóa ngoại thẻ
            $table->foreignId('tag_id')
                  ->constrained('tags')
                  ->cascadeOnDelete();

            // Không cho phép trùng tag trong cùng bài viết
            $table->unique(['post_id', 'tag_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_tag');
    }
};
