<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Dashboard quản trị
    public function index()
    {
        $totalPosts = Post::count();
        $publishedPosts = Post::where('status', 'published')->count();
        $draftPosts = Post::where('status', 'draft')->count();
        $scheduledPosts = Post::where('status', 'scheduled')->count();

        $totalUsers = User::count();
        $totalComments = Comment::count();

        $recentPosts = Post::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recentComments = Comment::with(['user', 'post'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'publishedPosts',
            'draftPosts',
            'scheduledPosts',
            'totalUsers',
            'totalComments',
            'recentPosts',
            'recentComments'
        ));
    }

    // =========================
    // QUẢN LÝ DANH MỤC
    // =========================

    // Danh sách danh mục
    public function categories()
    {
        $categories = Category::withCount('posts')
            ->latest()
            ->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    // Thêm danh mục
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $slug = Str::slug($validated['name']);

        if (Category::where('slug', $slug)->exists()) {
            return back()->withErrors([
                'name' => 'Tên danh mục này đã tồn tại.'
            ])->withInput();
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Thêm danh mục thành công!');
    }

    // Cập nhật danh mục
    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $slug = Str::slug($validated['name']);

        $exists = Category::where('slug', $slug)
            ->where('id', '!=', $category->id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'name' => 'Tên danh mục này đã tồn tại.'
            ])->withInput();
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Cập nhật danh mục thành công!');
    }

    // Xóa danh mục
    public function destroyCategory(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories')
            ->with('success', 'Xóa danh mục thành công!');
    }

    // =========================
    // QUẢN LÝ TAG
    // =========================

    // Danh sách thẻ
    public function tags()
    {
        $tags = Tag::withCount('posts')
            ->latest()
            ->paginate(10);

        return view('admin.tags.index', compact('tags'));
    }

    // Thêm thẻ
    public function storeTag(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $slug = Str::slug($validated['name']);

        if (Tag::where('slug', $slug)->exists()) {
            return back()->withErrors([
                'name' => 'Thẻ này đã tồn tại.'
            ])->withInput();
        }

        Tag::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.tags')
            ->with('success', 'Thêm thẻ thành công!');
    }

    // Cập nhật thẻ
    public function updateTag(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $slug = Str::slug($validated['name']);

        $exists = Tag::where('slug', $slug)
            ->where('id', '!=', $tag->id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'name' => 'Thẻ này đã tồn tại.'
            ])->withInput();
        }

        $tag->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.tags')
            ->with('success', 'Cập nhật thẻ thành công!');
    }

    // Xóa thẻ
    public function destroyTag(Tag $tag)
    {
        $tag->posts()->detach();
        $tag->delete();

        return redirect()->route('admin.tags')
            ->with('success', 'Xóa thẻ thành công!');
    }
}
