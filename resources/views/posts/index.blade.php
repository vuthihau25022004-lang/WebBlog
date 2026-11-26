@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')

<div class="container">

    <!-- Tiêu đề trang -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Khám phá bài viết</h2>

        @auth
            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i>
                Viết bài mới
            </a>
        @endauth
    </div>

    <!-- ================= TÌM KIẾM VÀ LỌC ================= -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">

            <form action="{{ route('posts.index') }}" method="GET">

                <div class="row g-3">

                    <!-- Tìm kiếm -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold">
                            Tìm kiếm bài viết
                        </label>

                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Nhập tiêu đề hoặc nội dung bài viết..."
                               value="{{ request('keyword') }}">
                    </div>

                    <!-- Lọc danh mục -->
                    <div class="col-md-5">
                        <label class="form-label fw-bold">
                            Danh mục
                        </label>

                        <select name="category" class="form-select">
                            <option value="">Tất cả danh mục</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Lọc tag -->
                    <div class="col-md-5">
                        <label class="form-label fw-bold">
                            Thẻ bài viết
                        </label>

                        <select name="tag" class="form-select">
                            <option value="">Tất cả thẻ</option>

                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ request('tag') == $tag->id ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Nút tìm kiếm -->
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>
                            Tìm kiếm
                        </button>
                    </div>

                    <!-- Đặt lại -->
                    <div class="col-12">
                        <a href="{{ route('posts.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Xóa bộ lọc
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- ================= DANH SÁCH BÀI VIẾT ================= -->

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Bài viết mới nhất</h4>

        <span class="text-muted small">
            {{ $posts->total() }} bài viết
        </span>
    </div>

    <div class="row">

        @forelse($posts as $post)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card shadow-sm h-100 border-0">

                    <!-- Ảnh bài viết -->
                    @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}"
                             class="card-img-top"
                             alt="{{ $post->title }}"
                             style="height: 210px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 210px;">
                            <span class="text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">

                        <!-- Danh mục -->
                        @if($post->category)
                            <div class="mb-2">
                                <a href="{{ route('categories.show', $post->category->slug) }}"
                                   class="badge bg-primary text-decoration-none">
                                    {{ $post->category->name }}
                                </a>
                            </div>
                        @endif

                        <!-- Tiêu đề -->
                        <h5 class="card-title fw-bold">
                            {{ $post->title }}
                        </h5>

                        <!-- Mô tả -->
                        <p class="card-text text-muted">
                            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                        </p>

                        <!-- Tag -->
                        @if($post->tags->count() > 0)
                            <div class="mb-3">
                                @foreach($post->tags as $tag)
                                    <a href="{{ route('tags.show', $tag->slug) }}"
                                       class="badge bg-secondary text-decoration-none me-1">
                                        #{{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <!-- Tác giả -->
                        <div class="small text-secondary mt-auto mb-3">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ $post->user->name ?? 'Không rõ' }}

                            <span class="mx-1">|</span>

                            <i class="bi bi-calendar3 me-1"></i>
                            {{ optional($post->published_at)->format('d/m/Y') }}
                        </div>

                        <!-- Đọc tiếp -->
                        <a href="{{ route('posts.show', $post->slug) }}"
                           class="btn btn-outline-primary w-100">
                            Đọc tiếp
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center py-4">
                    <i class="bi bi-search fs-2 d-block mb-2"></i>

                    <h5>Không tìm thấy bài viết!</h5>

                    <p class="mb-2">
                        Không có bài viết phù hợp với nội dung tìm kiếm hoặc bộ lọc của bạn.
                    </p>

                    <a href="{{ route('posts.index') }}"
                       class="btn btn-outline-primary btn-sm">
                        Xem tất cả bài viết
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    <!-- ================= PHÂN TRANG ================= -->

    <div class="d-flex justify-content-center mt-3">
        {{ $posts->links() }}
    </div>

</div>

@endsection
