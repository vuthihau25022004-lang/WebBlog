<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'WebBlog')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 25px;
        }

        .main-content {
            min-height: 75vh;
        }

        footer {
            background: #212529;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .user-name {
            color: #ffc107 !important;
            font-weight: bold;
        }

        .admin-link {
            color: #ffc107 !important;
            font-weight: bold;
        }

        .admin-link:hover {
            color: #fff !important;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('posts.index') }}">
            WebBlog
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('posts.index') }}">
                        Trang chủ
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('posts.create') }}">
                            Viết bài
                        </a>
                    </li>

                    {{-- Chỉ Admin mới nhìn thấy --}}
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link admin-link"
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i>
                                Quản trị Admin
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <span class="nav-link user-name">
                            Xin chào, {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('account.password.edit') }}">
                            <i class="bi bi-shield-lock"></i>
                            Đổi mật khẩu
                        </a>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}"
                              method="POST" class="d-inline">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-light btn-sm ms-lg-2">
                                Đăng xuất
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Đăng nhập
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-success btn-sm ms-lg-2"
                           href="{{ route('register') }}">
                            Đăng ký
                        </a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<div class="container main-content py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Đã xảy ra lỗi:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</div>

<footer>
    <p class="mb-0">
        © 2026 WebBlog - Chia sẻ kiến thức mỗi ngày
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
