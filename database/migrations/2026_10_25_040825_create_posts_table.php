<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            // Người đăng bài
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Danh mục bài viết (sẽ bổ sung khóa ngoại sau)
            $table->unsignedBigInteger('category_id')->nullable();

            // Thông tin bài viết
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('content');

            // Ảnh đại diện
            $table->string('featured_image')->nullable();

            // Trạng thái: draft, published, scheduled
            $table->enum('status', [
                'draft',
                'published',
                'scheduled'
            ])->default('draft');

            // Thời gian đăng bài
            $table->timestamp('published_at')->nullable();

            // Thời gian tạo và cập nhật
            $table->timestamps();

            // Thùng rác
            $table->softDeletes();

            // Tối ưu truy vấn
            $table->index('status');
            $table->index('category_id');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
