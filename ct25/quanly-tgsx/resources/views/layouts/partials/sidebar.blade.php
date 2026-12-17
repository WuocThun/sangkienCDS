<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-emblem">906</div>
        <h2>TIỂU ĐOÀN 906</h2>
        <p>HỆ THỐNG QUẢN LÝ TGSX</p>
    </div>
    <div class="menu-title">DANH MỤC CHỨC NĂNG</div>
    <nav class="menu" aria-label="Danh mục chức năng">
        @php
            $menus = [
                ['dashboard', '▦', 'Tổng quan'],
                ['tgsx.google-sheets', '▤', 'Sổ hạch toán TGSX'],
                ['tgsx.index', '+', 'Nhập liệu TGSX'],
                ['tgsx.approvals.index', '✓', 'Duyệt đề nghị'],
                ['tgsx.reports', '▥', 'Báo cáo thống kê'],
                ['tgsx.monthly-comparison', '⇄', 'So sánh giữa các tháng'],
            ];
        @endphp
        @foreach($menus as [$route, $icon, $label])
            @continue($route === 'tgsx.approvals.index' && !in_array(auth()->user()?->role, ['admin', 'c25'], true))
            <a href="{{ route($route) }}" title="{{ $label }}"
               class="{{ request()->routeIs($route === 'tgsx.approvals.index' ? 'tgsx.approvals.*' : $route) ? 'active' : '' }}">
                <span class="menu-icon" aria-hidden="true">{{ $icon }}</span>
                <span class="menu-text">{{ $label }}</span>
            </a>
        @endforeach
    </nav>
    <div class="sidebar-bottom">PHẦN MỀM CHUYỂN ĐỔI SỐ<br>TIỂU ĐOÀN 906</div>
</aside>
