@extends('layouts.app')

@section('title', 'Tạo bài viết mới')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0">Tạo bài viết mới</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('posts.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- Tiêu đề -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Tiêu đề bài viết <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Nhập tiêu đề bài viết"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mô tả -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả ngắn</label>

                        <textarea name="excerpt"
                                  class="form-control @error('excerpt') is-invalid @enderror"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Giới thiệu ngắn về bài viết">{{ old('excerpt') }}</textarea>

                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nội dung -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Nội dung bài viết <span class="text-danger">*</span>
                        </label>

                        <textarea name="content"
                                  class="form-control @error('content') is-invalid @enderror"
                                  rows="10"
                                  placeholder="Nhập nội dung bài viết..."
                                  required>{{ old('content') }}</textarea>

                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Danh mục -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Danh mục <span class="text-danger">*</span>
                        </label>

                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>

                            <option value="">-- Chọn danh mục --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tags -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Thẻ bài viết (Tags)</label>

                        <div class="border rounded p-3">
                            @forelse($tags as $tag)
                                <div class="form-check form-check-inline mb-2">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="tags[]"
                                           value="{{ $tag->id }}"
                                           id="tag_{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>

                                    <label class="form-check-label"
                                           for="tag_{{ $tag->id }}">
                                        {{ $tag->name }}
                                    </label>
                                </div>
                            @empty
                                <p class="text-muted mb-0">
                                    Chưa có thẻ bài viết.
                                </p>
                            @endforelse
                        </div>

                        @error('tags')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        @error('tags.*')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Ảnh đại diện -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ảnh đại diện</label>

                        <input type="file"
                               name="featured_image"
                               class="form-control @error('featured_image') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Chấp nhận JPG, JPEG, PNG, WEBP. Dung lượng tối đa 5MB.
                        </small>

                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Trạng thái -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Trạng thái bài viết
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="draft"
                                {{ old('status', 'published') == 'draft' ? 'selected' : '' }}>
                                Bản nháp
                            </option>

                            <option value="published"
                                {{ old('status', 'published') == 'published' ? 'selected' : '' }}>
                                Đăng ngay
                            </option>

                            <option value="scheduled"
                                {{ old('status') == 'scheduled' ? 'selected' : '' }}>
                                Lên lịch đăng
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Thời gian lên lịch -->
                    <div class="mb-3" id="scheduleField" style="display: none;">
                        <label class="form-label fw-bold">
                            Thời gian đăng bài
                        </label>

                        <input type="datetime-local"
                               name="published_at"
                               id="published_at"
                               class="form-control @error('published_at') is-invalid @enderror"
                               value="{{ old('published_at') }}">

                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nút chức năng -->
                    <div class="d-flex gap-2 mt-4">

                        <button type="submit" class="btn btn-primary">
                            Lưu bài viết
                        </button>

                        <a href="{{ route('posts.index') }}"
                           class="btn btn-secondary">
                            Hủy
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    const statusSelect = document.getElementById('status');
    const scheduleField = document.getElementById('scheduleField');
    const publishedAtInput = document.getElementById('published_at');

    function toggleScheduleField() {
        if (statusSelect.value === 'scheduled') {
            scheduleField.style.display = 'block';
            publishedAtInput.required = true;
        } else {
            scheduleField.style.display = 'none';
            publishedAtInput.required = false;
        }
    }

    statusSelect.addEventListener('change', toggleScheduleField);

    toggleScheduleField();
</script>

@endsection
