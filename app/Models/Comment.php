<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'content',
    ];

    // Bài viết chứa bình luận
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Người viết bình luận
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Bình luận gốc
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // Các câu trả lời của bình luận
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')
            ->with(['user', 'replies.user'])
            ->orderBy('created_at');
    }
}
