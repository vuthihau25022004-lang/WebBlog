@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0">
                <div class="card-body p-4">

                    <h2 class="text-center mb-2">Đăng nhập</h2>
                    <p class="text-center text-muted mb-4">
                        Chào mừng bạn quay trở lại WebBlog!
                    </p>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Nhập email của bạn"
                                required
                                autofocus
                            >

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mật khẩu</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Nhập mật khẩu"
                                required
                            >

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            Đăng nhập
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted">Chưa có tài khoản?</span>
                        <a href="{{ route('register') }}" class="text-success text-decoration-none">
                            Đăng ký ngay
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
