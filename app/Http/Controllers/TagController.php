<?php

namespace App\Http\Controllers;

use App\Models\Tag;

class TagController extends Controller
{
    // Hiển thị danh sách thẻ
    public function index()
    {
        $tags = Tag::withCount([
            'posts' => function ($query) {
                $query->where('status', 'published');
            }
        ])
            ->latest()
            ->get();

        return view('tags.index', compact('tags'));
    }

    // Hiển thị bài viết theo thẻ
    public function show($slug)
    {
        $tag = Tag::where('slug', $slug)
            ->firstOrFail();

        $posts = $tag->posts()
            ->where('status', 'published')
            ->with(['user', 'category', 'tags'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tags.show', compact(
            'tag',
            'posts'
        ));
    }
}
