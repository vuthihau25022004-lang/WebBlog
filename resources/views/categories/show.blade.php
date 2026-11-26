@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Tiêu đề danh mục --}}
    <div class="mb-4">
        <a href="{{ route('categories.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Tất cả danh mục
        </a>

        <div class="mt-3">
            <span class="text-primary">
                <i class="bi bi-folder2-open"></i> DANH MỤC
            </span>

            <h2 class="fw-bold mt-2">
                {{ $category->name }}
            </h2>

            <p class="text-muted">
                {{ $category->description ?: 'Các bài viết thuộc danh mục ' . $category->name }}
            </p>

            <span class="badge bg-primary">
                {{ $posts->total() }} bài viết
            </span>
        </div>
    </div>

    <hr>

    {{-- Danh sách bài viết --}}
    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">

                    @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}"
                             class="card-img-top"
                             alt="{{ $post->title }}"
                             style="height: 210px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 210px;">
                            <i class="bi bi-image fs-1 text-secondary"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column p-4">

                        <h5 class="fw-bold">
                            {{ $post->title }}
                        </h5>

                        <p class="text-muted">
                            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                        </p>

                        {{-- Tags --}}
                        @if($post->tags->isNotEmpty())
                            <div class="mb-3">
                                @foreach($post->tags as $tag)
                                    <a href="{{ route('tags.show', $tag->slug) }}"
                                       class="badge bg-light text-primary text-decoration-none me-1">
                                        #{{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-auto">
                            <div class="small text-muted mb-3">
                                <i class="bi bi-person"></i>
                                {{ $post->user->name ?? 'Người dùng' }}

                                <span class="mx-1">·</span>

                                <i class="bi bi-calendar3"></i>
                                {{ $post->published_at ? $post->published_at->format('d/m/Y') : $post->created_at->format('d/m/Y') }}
                            </div>

                            <a href="{{ route('posts.show', $post->slug) }}"
                               class="btn btn-outline-primary w-100">
                                Đọc bài viết
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-4">
                    <i class="bi bi-info-circle fs-3"></i>
                    <p class="mb-0 mt-2">
                        Chưa có bài viết nào được xuất bản trong danh mục này.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Phân trang --}}
    <div class="mt-4">
        {{ $posts->links() }}
    </div>

    <div class="mt-3">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">
            <i class="bi bi-house"></i> Về trang chủ
        </a>
    </div>

</div>
@endsection
