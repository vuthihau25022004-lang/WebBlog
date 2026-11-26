<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // Hiển thị danh sách bài viết, tìm kiếm và lọc
    public function index(Request $request)
    {
        $query = Post::where('status', 'published')
            ->with(['user', 'category', 'tags']);

        // Tìm kiếm theo tiêu đề, nội dung và mô tả
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%")
                    ->orWhere('excerpt', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Lọc theo tag
        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag);
            });
        }

        // Sắp xếp bài viết mới nhất trước
        $posts = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Dữ liệu danh mục và tag cho bộ lọc
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.index', compact(
            'posts',
            'categories',
            'tags'
        ));
    }

    // Hiển thị chi tiết bài viết
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->with(['user', 'category', 'tags', 'comments.user'])
            ->firstOrFail();

        return view('posts.show', compact('post'));
    }

    // Hiển thị form tạo bài viết
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.create', compact('categories', 'tags'));
    }

    // Lưu bài viết mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'required_if:status,scheduled|nullable|date|after:now',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề bài viết.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'excerpt.max' => 'Mô tả không được vượt quá 500 ký tự.',
            'content.required' => 'Vui lòng nhập nội dung bài viết.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists' => 'Danh mục không hợp lệ.',
            'tags.*.exists' => 'Có thẻ bài viết không hợp lệ.',
            'featured_image.image' => 'File tải lên phải là hình ảnh.',
            'featured_image.mimes' => 'Ảnh phải có định dạng JPG, JPEG, PNG hoặc WEBP.',
            'featured_image.max' => 'Ảnh không được vượt quá 5MB.',
            'status.required' => 'Vui lòng chọn trạng thái bài viết.',
            'published_at.required_if' => 'Vui lòng chọn thời gian đăng bài.',
            'published_at.after' => 'Thời gian đăng phải ở tương lai.',
        ]);

        $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(6));

        if ($validated['status'] === 'published') {
            $publishedAt = now();
        } elseif ($validated['status'] === 'scheduled') {
            $publishedAt = $validated['published_at'];
        } else {
            $publishedAt = null;
        }

        $imagePath = null;

        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')
                ->store('posts', 'public');
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'featured_image' => $imagePath,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        $post->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('posts.index')
            ->with('success', 'Tạo bài viết thành công!');
    }

    // Kiểm tra chủ sở hữu bài viết
    private function checkPostOwner(Post $post)
    {
        if ($post->user_id != Auth::id()) {
            abort(403, 'Bạn chỉ được chỉnh sửa bài viết của chính mình.');
        }
    }

    // Hiển thị form chỉnh sửa
    public function edit($id)
    {
        $post = Post::findOrFail($id);

        $this->checkPostOwner($post);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    // Cập nhật bài viết
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $this->checkPostOwner($post);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề bài viết.',
            'content.required' => 'Vui lòng nhập nội dung bài viết.',
        ]);

        $post->update([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(6)),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
        ]);

        return redirect()->route('posts.show', $post->slug)
            ->with('success', 'Cập nhật bài viết thành công!');
    }

    // Xóa bài viết
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        $user = Auth::user();

        $isOwner = $post->user_id == $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isOwner && !$isAdmin) {
            abort(403, 'Bạn không có quyền xóa bài viết này.');
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Xóa bài viết thành công!');
    }
}
