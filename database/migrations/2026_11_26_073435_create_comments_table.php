<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // Bài viết được bình luận
            $table->foreignId('post_id')
                  ->constrained('posts')
                  ->cascadeOnDelete();

            // Người viết bình luận
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Nội dung bình luận
            $table->text('content');

            // Thời gian tạo và cập nhật
            $table->timestamps();

            // Tối ưu truy vấn
            $table->index(['post_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
