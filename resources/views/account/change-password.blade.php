@extends('layouts.app')

@section('title', 'Đổi mật khẩu')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="bi bi-shield-lock me-2"></i>
                        Đổi mật khẩu
                    </h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted mb-4">
                        Vui lòng nhập mật khẩu hiện tại và thiết lập mật khẩu mới cho tài khoản của bạn.
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Không thể đổi mật khẩu!</strong>

                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('account.password.update') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <!-- Mật khẩu hiện tại -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Mật khẩu hiện tại
                            </label>

                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   placeholder="Nhập mật khẩu hiện tại"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <!-- Mật khẩu mới -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Mật khẩu mới
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Nhập mật khẩu mới"
                                   autocomplete="new-password"
                                   required>

                            <small class="text-muted">
                                Mật khẩu mới phải có ít nhất 8 ký tự.
                            </small>
                        </div>

                        <!-- Xác nhận mật khẩu -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Xác nhận mật khẩu mới
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Nhập lại mật khẩu mới"
                                   autocomplete="new-password"
                                   required>
                        </div>

                        <!-- Nút chức năng -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Đổi mật khẩu
                            </button>

                            <a href="{{ route('posts.index') }}"
                               class="btn btn-secondary">
                                Quay lại
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
