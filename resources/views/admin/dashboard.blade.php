@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-speedometer2 text-primary"></i>
                Trang quản trị
            </h2>
            <p class="text-muted mb-0">
                Chào mừng bạn đến với hệ thống quản trị WebBlog.
            </p>
        </div>

        <span class="badge bg-primary fs-6">
            Administrator
        </span>
    </div>

    {{-- Quản lý nội dung --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-gear-wide-connected text-primary"></i>
                Quản lý nội dung
            </h5>

            <p class="text-muted">
                Quản lý danh mục và thẻ để phân loại các bài viết trên WebBlog.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.categories') }}"
                   class="btn btn-primary">
                    <i class="bi bi-folder"></i>
                    Quản lý danh mục
                </a>

                <a href="{{ route('admin.tags') }}"
                   class="btn btn-success">
                    <i class="bi bi-tags"></i>
                    Quản lý Tags
                </a>
            </div>
        </div>
    </div>

    {{-- Thống kê --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Tổng bài viết</p>
                            <h3 class="fw-bold">{{ $totalPosts }}</h3>
                        </div>
                        <i class="bi bi-file-earmark-text fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Bài viết đã đăng</p>
                            <h3 class="fw-bold text-success">{{ $publishedPosts }}</h3>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Bài viết nháp</p>
                            <h3 class="fw-bold text-warning">{{ $draftPosts }}</h3>
                        </div>
                        <i class="bi bi-pencil-square fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Bài viết đã lên lịch</p>
                            <h3 class="fw-bold text-info">{{ $scheduledPosts }}</h3>
                        </div>
                        <i class="bi bi-calendar-check fs-1 text-info"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Thành viên</p>
                            <h3 class="fw-bold">{{ $totalUsers }}</h3>
                        </div>
                        <i class="bi bi-people fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Bình luận</p>
                            <h3 class="fw-bold">{{ $totalComments }}</h3>
                        </div>
                        <i class="bi bi-chat-dots fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Bài viết gần đây --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text"></i>
                Bài viết gần đây
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tiêu đề</th>
                            <th>Tác giả</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentPosts as $post)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $post->title }}
                                </td>

                                <td>
                                    {{ $post->user->name ?? 'Không xác định' }}
                                </td>

                                <td>
                                    @if($post->status === 'published')
                                        <span class="badge bg-success">Đã đăng</span>
                                    @elseif($post->status === 'draft')
                                        <span class="badge bg-warning text-dark">Bản nháp</span>
                                    @else
                                        <span class="badge bg-info">Đã lên lịch</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $post->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Chưa có bài viết nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bình luận gần đây --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-chat-dots"></i>
                Bình luận gần đây
            </h5>
        </div>

        <div class="card-body">
            @forelse($recentComments as $comment)
                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between flex-wrap">
                        <strong>
                            {{ $comment->user->name ?? 'Người dùng' }}
                        </strong>

                        <small class="text-muted">
                            {{ $comment->created_at->format('d/m/Y H:i') }}
                        </small>
                    </div>

                    <p class="mb-1 mt-2">
                        {{ $comment->content }}
                    </p>

                    <small class="text-muted">
                        Bài viết:
                        {{ $comment->post->title ?? 'Bài viết không còn tồn tại' }}
                    </small>
                </div>
            @empty
                <p class="text-muted text-center mb-0">
                    Chưa có bình luận nào.
                </p>
            @endforelse
        </div>
    </div>

    {{-- Về trang chủ --}}
    <div class="mt-4">
        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-house"></i>
            Về trang chủ
        </a>
    </div>

</div>
@endsection
