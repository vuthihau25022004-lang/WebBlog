<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    // Hiển thị danh sách danh mục
    public function index()
    {
        $categories = Category::withCount([
            'posts' => function ($query) {
                $query->where('status', 'published');
            }
        ])
            ->latest()
            ->get();

        return view('categories.index', compact('categories'));
    }

    // Hiển thị bài viết theo danh mục
    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->firstOrFail();

        $posts = $category->posts()
            ->where('status', 'published')
            ->with(['user', 'category', 'tags'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('categories.show', compact(
            'category',
            'posts'
        ));
    }
}
