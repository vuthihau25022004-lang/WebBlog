@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold">Danh mục bài viết</h2>
        <p class="text-muted">Khám phá các bài viết theo từng chủ đề.</p>
    </div>

    <div class="row g-4">
        @forelse($categories as $category)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <i class="bi bi-folder2-open fs-1 text-primary"></i>
                        </div>

                        <h5 class="fw-bold">
                            {{ $category->name }}
                        </h5>

                        <p class="text-muted">
                            {{ $category->description ?: 'Khám phá các bài viết thuộc danh mục này.' }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-dark">
                                {{ $category->posts_count }} bài viết
                            </span>

                            <a href="{{ route('categories.show', $category->slug) }}"
                               class="btn btn-outline-primary btn-sm">
                                Xem bài viết
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Hiện chưa có danh mục nào.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại trang chủ
        </a>
    </div>
</div>
@endsection
