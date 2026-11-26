@extends('layouts.app')

@section('title', $post->title)

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- ================= BÀI VIẾT ================= -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">

                    <h1 class="mb-3">{{ $post->title }}</h1>

                    <div class="text-muted mb-3">
                        <i class="bi bi-person"></i>
                        Tác giả: {{ $post->user->name }}

                        <span class="mx-2">|</span>

                        Ngày đăng:
                        {{ optional($post->published_at)->format('d/m/Y H:i') }}
                    </div>

                    <!-- Danh mục -->
                    @if($post->category)
                        <div class="mb-3">
                            <a href="{{ route('categories.show', $post->category->slug) }}"
                               class="badge bg-primary text-decoration-none p-2">
                                {{ $post->category->name }}
                            </a>
                        </div>
                    @endif

                    <!-- Tags -->
                    @if($post->tags->count() > 0)
                        <div class="mb-3">
                            @foreach($post->tags as $tag)
                                <a href="{{ route('tags.show', $tag->slug) }}"
                                   class="badge bg-secondary text-decoration-none p-2 me-1">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <!-- Ảnh bài viết -->
                    @if($post->featured_image)
                        <div class="mb-4 text-center">
                            <img src="{{ asset('storage/' . $post->featured_image) }}"
                                 alt="{{ $post->title }}"
                                 class="img-fluid rounded"
                                 style="width: 100%; max-height: 500px; object-fit: cover;">
                        </div>
                    @endif

                    <!-- Mô tả -->
                    @if($post->excerpt)
                        <div class="bg-light p-3 rounded mb-4">
                            <p class="mb-0 text-muted">{{ $post->excerpt }}</p>
                        </div>
                    @endif

                    <!-- Nội dung -->
                    <div class="post-content mb-4"
                         style="font-size: 17px; line-height: 1.9;">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    <!-- Quyền chỉnh sửa và xóa bài viết -->
                    @auth
                        <hr>

                        <div class="d-flex gap-2 flex-wrap">

                            @if(Auth::id() == $post->user_id)
                                <a href="{{ route('posts.edit', $post->id) }}"
                                   class="btn btn-warning">
                                    Chỉnh sửa bài viết
                                </a>
                            @endif

                            @if(Auth::id() == $post->user_id || Auth::user()->role === 'admin')
                                <form action="{{ route('posts.destroy', $post->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này không?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Xóa bài viết
                                    </button>
                                </form>
                            @endif

                        </div>
                    @endauth

                </div>
            </div>

            <!-- ================= KHU VỰC BÌNH LUẬN ================= -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">

                    <h4 class="mb-4">
                        Bình luận ({{ $post->comments->count() }})
                    </h4>

                    <!-- Form bình luận -->
                    @auth
                        <form action="{{ route('comments.store', $post->id) }}"
                              method="POST"
                              class="mb-4">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Viết bình luận của bạn
                                </label>

                                <textarea name="content"
                                          class="form-control @error('content') is-invalid @enderror"
                                          rows="3"
                                          maxlength="2000"
                                          placeholder="Nhập nội dung bình luận..."
                                          required>{{ old('content') }}</textarea>

                                @error('content')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Gửi bình luận
                            </button>
                        </form>
                    @else
                        <div class="alert alert-info">
                            Bạn cần
                            <a href="{{ route('login') }}">đăng nhập</a>
                            để viết bình luận.
                        </div>
                    @endauth

                    <hr>

                    <!-- Danh sách bình luận gốc -->
                    @forelse(
                        $post->comments->whereNull('parent_id')->sortByDesc('created_at')
                        as $comment
                    )

                        <div class="border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-start">

                                <div>
                                    <strong>{{ $comment->user->name }}</strong>

                                    <div class="text-muted small">
                                        {{ $comment->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>

                                <!-- Chỉ chủ bình luận hoặc Admin được xóa -->
                                @auth
                                    @if(
                                        Auth::id() == $comment->user_id ||
                                        Auth::user()->role === 'admin'
                                    )
                                        <form action="{{ route('comments.destroy', $comment->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Xóa
                                            </button>
                                        </form>
                                    @endif
                                @endauth

                            </div>

                            <p class="mt-2 mb-2">
                                {{ $comment->content }}
                            </p>

                            <!-- Nút trả lời -->
                            @auth
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary mb-2"
                                        onclick="document.getElementById('reply-{{ $comment->id }}').classList.toggle('d-none')">
                                    Trả lời
                                </button>

                                <!-- Form trả lời -->
                                <form id="reply-{{ $comment->id }}"
                                      action="{{ route('comments.store', $post->id) }}"
                                      method="POST"
                                      class="d-none mt-2">

                                    @csrf

                                    <input type="hidden"
                                           name="parent_id"
                                           value="{{ $comment->id }}">

                                    <textarea name="content"
                                              class="form-control mb-2"
                                              rows="2"
                                              maxlength="2000"
                                              placeholder="Nhập câu trả lời..."
                                              required></textarea>

                                    <button type="submit"
                                            class="btn btn-sm btn-primary">
                                        Gửi trả lời
                                    </button>
                                </form>
                            @endauth

                            <!-- Các câu trả lời -->
                            @foreach($comment->replies as $reply)

                                <div class="border-start border-3 ps-3 ms-3 mt-3">

                                    <div class="d-flex justify-content-between align-items-start">

                                        <div>
                                            <strong>{{ $reply->user->name }}</strong>

                                            <span class="badge bg-secondary">
                                                Đã trả lời
                                            </span>

                                            <div class="text-muted small">
                                                {{ $reply->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>

                                        <!-- Chỉ chủ câu trả lời hoặc Admin được xóa -->
                                        @auth
                                            @if(
                                                Auth::id() == $reply->user_id ||
                                                Auth::user()->role === 'admin'
                                            )
                                                <form action="{{ route('comments.destroy', $reply->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Bạn có chắc muốn xóa câu trả lời này?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger">
                                                        Xóa
                                                    </button>
                                                </form>
                                            @endif
                                        @endauth

                                    </div>

                                    <p class="mt-2 mb-0">
                                        {{ $reply->content }}
                                    </p>

                                </div>

                            @endforeach

                        </div>

                    @empty

                        <p class="text-muted text-center">
                            Chưa có bình luận nào.
                            Hãy là người đầu tiên bình luận!
                        </p>

                    @endforelse

                </div>
            </div>

            <!-- Quay lại -->
            <div class="mb-4">
                <a href="{{ route('posts.index') }}"
                   class="btn btn-secondary">
                    Quay lại trang chủ
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
