@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-tags text-primary"></i>
            Khám phá thẻ bài viết
        </h2>
        <p class="text-muted">
            Tìm kiếm bài viết thông qua các từ khóa và chủ đề.
        </p>
    </div>

    <div class="row g-3">
        @forelse($tags as $tag)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-3">

                        <div class="mb-3">
                            <i class="bi bi-hash fs-2 text-primary"></i>
                        </div>

                        <h5 class="fw-bold">
                            {{ $tag->name }}
                        </h5>

                        <p class="text-muted small">
                            {{ $tag->description ?: 'Khám phá các bài viết với chủ đề này.' }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="badge bg-light text-dark">
                                {{ $tag->posts_count }} bài viết
                            </span>

                            <a href="{{ route('tags.show', $tag->slug) }}"
                               class="btn btn-sm btn-outline-primary">
                                Khám phá
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Hiện chưa có thẻ bài viết nào.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">
            <i class="bi bi-house"></i> Về trang chủ
        </a>
    </div>

</div>
@endsection
