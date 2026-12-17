    <!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AK Training Simulator')</title>
    <meta name="description" content="Ứng dụng học tập và huấn luyện kiến thức AK dành cho chiến sĩ mới - Tiểu đoàn 904, Lữ đoàn 88.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-mark">904</div>
            <div class="brand-text">
                <strong>AK TRAINING SIMULATOR</strong>
                <span>TIỂU ĐOÀN 904 · LỮ ĐOÀN 88</span>
            </div>
        </a>

<nav class="main-nav">
    <a href="{{ route('home') }}">TRANG CHỦ</a>
    <a href="{{ route('lessons') }}">NỘI DUNG HUẤN LUYỆN</a>
    <a href="{{ route('simulator.index') }}">MÔ PHỎNG 3D</a>
</nav>

    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <strong>TIỂU ĐOÀN 904 – LỮ ĐOÀN 88</strong>
        <span>Ứng dụng hỗ trợ học tập và huấn luyện chiến sĩ mới</span>
    </footer>
</body>
</html>
