<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Thêm bình luận hoặc trả lời bình luận
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ], [
            'content.required' => 'Vui lòng nhập nội dung.',
            'content.max' => 'Nội dung không được vượt quá 2000 ký tự.',
        ]);

        if ($post->status !== 'published') {
            abort(404);
        }

        $parentId = $validated['parent_id'] ?? null;

        // Nếu trả lời, bình luận gốc phải thuộc bài viết này
        if ($parentId) {
            Comment::where('id', $parentId)
                ->where('post_id', $post->id)
                ->whereNull('parent_id')
                ->firstOrFail();
        }

        $post->comments()->create([
            'user_id' => Auth::id(),
            'parent_id' => $parentId,
            'content' => $validated['content'],
        ]);

        return back()->with('success', $parentId
            ? 'Trả lời bình luận thành công!'
            : 'Bình luận của bạn đã được đăng!');
    }

    // Xóa bình luận hoặc câu trả lời
    // Thành viên chỉ xóa bình luận của mình
    // Admin được xóa bình luận của tất cả mọi người
    public function destroy(Comment $comment)
    {
        $user = Auth::user();

        $isCommentOwner = $comment->user_id == $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isCommentOwner && !$isAdmin) {
            abort(403, 'Bạn không có quyền xóa bình luận này.');
        }

        // Xóa bình luận
        $comment->delete();

        return back()->with('success', 'Xóa bình luận thành công!');
    }
}
