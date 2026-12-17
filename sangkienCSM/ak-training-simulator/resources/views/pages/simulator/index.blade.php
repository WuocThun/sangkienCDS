@extends('layouts.app')

@section('title', 'Phòng mô phỏng 3D | AK Training Simulator')

@section('content')
<div class="sim3d-page">
    <header class="sim3d-head">
        <div>
            <div class="sim3d-kicker">TIỂU ĐOÀN 904 · LỮ ĐOÀN 88</div>
            <h1>PHÒNG MÔ PHỎNG 3D</h1>
            <p>Không gian học tập trực quan – quan sát, tìm hiểu và củng cố kiến thức.</p>
        </div>
        <a class="sim3d-back" href="{{ route('lessons') }}">← DANH SÁCH BÀI HỌC</a>
    </header>

    <main class="sim3d-layout">
        <section class="sim3d-viewer">
            <div class="sim3d-bar">
                <div class="sim3d-live">KHÔNG GIAN QUAN SÁT</div>
                <span id="sim3d-status">ĐANG KHỞI TẠO 3D</span>
            </div>
            <div class="sim3d-stage">
                <canvas id="simulator-canvas" aria-label="Khung quan sát mô hình 3D"></canvas>
                <div class="sim3d-stage-label">
                    <strong id="sim3d-model-name">MÔ HÌNH TRƯNG BÀY</strong>
                    <span>CHẾ ĐỘ QUAN SÁT TRỰC QUAN</span>
                </div>
                <div class="sim3d-tip">Kéo để xoay góc nhìn · Cuộn để phóng to / thu nhỏ</div>
            </div>
            <div class="sim3d-controls">
                <button id="sim3d-zoom-out" type="button" aria-label="Thu nhỏ">−</button>
                <button id="sim3d-home" type="button">ĐẶT LẠI GÓC NHÌN</button>
                <button id="sim3d-zoom-in" type="button" aria-label="Phóng to">+</button>
            </div>
        </section>

        <aside class="sim3d-panel">
            <div class="sim3d-panel-title">
                <div class="sim3d-index">01</div>
                <div><h2>TRUNG TÂM HỌC TẬP</h2><p>Thông tin không gian mô phỏng</p></div>
            </div>
            <div class="sim3d-model-card">
                <small>TÀI NGUYÊN HIỂN THỊ</small>
                <strong>Mô hình 3D tĩnh</strong>
                <p>Khung hiển thị hỗ trợ nạp mô hình GLB nội bộ. Khi chưa có tệp mô hình, hệ thống hiển thị vật thể mẫu để kiểm tra chức năng 3D.</p>
            </div>
            <div class="sim3d-section-title">HƯỚNG DẪN ĐIỀU KHIỂN</div>
            <div class="sim3d-guide">
                <div><b>01</b><p>Kéo chuột hoặc vuốt để thay đổi góc quan sát.</p></div>
                <div><b>02</b><p>Dùng con lăn hoặc nút cộng, trừ để điều chỉnh khoảng cách.</p></div>
                <div><b>03</b><p>Chọn đặt lại góc nhìn để trở về vị trí ban đầu.</p></div>
            </div>
            <div class="sim3d-notice">
                <strong>LƯU Ý VỀ TÀI NGUYÊN</strong>
                <p>Muốn hiển thị mô hình chuyên môn, cần bổ sung tệp 3D tĩnh đã được đơn vị phê duyệt vào thư mục tài nguyên nội bộ.</p>
            </div>
        </aside>
    </main>

    <section class="sim3d-bottom">
        <article class="sim3d-feature"><span>MODULE 01</span><h3>Quan sát trực quan</h3><p>Không gian 3D hỗ trợ xoay, phóng to và thu nhỏ mô hình.</p></article>
        <article class="sim3d-feature"><span>MODULE 02</span><h3>Thư viện hình ảnh</h3><p>Khu vực dành cho hình minh họa và nội dung nhận biết được phê duyệt.</p></article>
        <article class="sim3d-feature"><span>MODULE 03</span><h3>Củng cố kiến thức</h3><p>Có thể mở rộng thành câu hỏi ôn tập và đánh giá kiến thức.</p></article>
    </section>
</div>
@endsection
