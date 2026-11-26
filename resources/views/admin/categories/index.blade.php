@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold">
                <i class="bi bi-folder2-open text-primary"></i>
                Quản lý danh mục
            </h2>
            <p class="text-muted mb-0">
                Thêm, chỉnh sửa và xóa danh mục bài viết.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form thêm danh mục --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-plus-circle text-success"></i>
                Thêm danh mục mới
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Tên danh mục</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Ví dụ: Công nghệ" required>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Mô tả</label>
                        <input type="text" name="description" class="form-control"
                               value="{{ old('description') }}"
                               placeholder="Mô tả danh mục">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-plus-lg"></i> Thêm mới
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Danh sách danh mục --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Danh sách danh mục ({{ $categories->total() }})
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">STT</th>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th>Mô tả</th>
                            <th>Số bài viết</th>
                            <th width="20%">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $index => $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $index }}</td>

                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td>
                                    <code>{{ $category->slug }}</code>
                                </td>

                                <td>{{ $category->description ?: 'Chưa có mô tả' }}</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $category->posts_count }}
                                    </span>
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategory{{ $category->id }}">
                                        <i class="bi bi-pencil-square"></i> Sửa
                                    </button>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            {{-- Modal sửa danh mục --}}
                            <div class="modal fade"
                                 id="editCategory{{ $category->id }}"
                                 tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form action="{{ route('admin.categories.update', $category->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">
                                                    Chỉnh sửa danh mục
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Tên danh mục</label>
                                                    <input type="text" name="name"
                                                           class="form-control"
                                                           value="{{ $category->name }}"
                                                           required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Mô tả</label>
                                                    <textarea name="description"
                                                              class="form-control"
                                                              rows="3">{{ $category->description }}</textarea>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Hủy
                                                </button>

                                                <button type="submit" class="btn btn-primary">
                                                    Lưu thay đổi
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Chưa có danh mục nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $categories->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
