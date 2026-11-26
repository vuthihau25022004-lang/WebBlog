@extends('layouts.app')

@section('title', 'Chỉnh sửa bài viết')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Chỉnh sửa bài viết</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('posts.update', $post->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tiêu đề bài viết</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $post->title) }}">

                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả ngắn</label>
                <textarea name="excerpt"
                          class="form-control"
                          rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Nội dung bài viết</label>
                <textarea name="content"
                          class="form-control"
                          rows="8">{{ old('content', $post->content) }}</textarea>

                @error('content')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">
                Cập nhật bài viết
            </button>

            <a href="{{ route('posts.index') }}"
               class="btn btn-secondary">
                Quay lại
            </a>

        </form>

    </div>
</div>

@endsection
