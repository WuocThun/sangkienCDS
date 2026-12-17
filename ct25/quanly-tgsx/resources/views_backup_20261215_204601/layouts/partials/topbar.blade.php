<div class="topbar">
    <span>Hệ thống quản lý nội bộ / @yield('title', 'TGSX')</span>
    @auth
        <div>
            <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Đăng xuất</button>
            </form>
        </div>
    @endauth
</div>
