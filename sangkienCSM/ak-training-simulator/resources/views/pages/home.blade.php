@extends('layouts.app')

@section('title', 'Trang chủ | AK Training Simulator')

@section('content')
<section class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div class="eyebrow">
            <span class="eyebrow-line"></span>
            TIỂU ĐOÀN 904 · LỮ ĐOÀN 88
        </div>

        <p class="hero-kicker">NỀ NẾP · KỶ LUẬT · CHÍNH QUY</p>

        <h1>
            HUẤN LUYỆN<br>
            <span>CHIẾN SĨ MỚI</span>
        </h1>

        <div class="hero-divider"></div>

        <p class="hero-description">
            Hệ thống học tập trực quan, hỗ trợ chiến sĩ mới tìm hiểu
            kiến thức cơ bản về súng AK, nhận biết các bộ phận,
            nắm vững nguyên tắc an toàn và củng cố kiến thức huấn luyện.
        </p>

        <a href="{{ route('lessons') }}" class="start-button">
            <span class="start-icon">▶</span>
            BẮT ĐẦU HUẤN LUYỆN
            <span class="button-arrow">→</span>
        </a>

        <div class="hero-note">
            <span class="note-dot"></span>
            HỌC TẬP TRỰC QUAN · CHỦ ĐỘNG · HIỆU QUẢ
        </div>
    </div>

    <div class="hero-visual">
        <div class="visual-frame">
            <div class="visual-top">
                <span>AK TRAINING</span>
                <span>904 / 88</span>
            </div>

          <div class="ak-placeholder">
    <img src="{{ asset('images/ak-banner.png') }}" alt="Hình ảnh súng AK phục vụ học tập">
    <div class="ak-caption">HÌNH ẢNH CHỦ ĐỀ HUẤN LUYỆN</div>
</div>

            <div class="visual-bottom">
                <span>KIẾN THỨC CƠ BẢN</span>
                <span>HUẤN LUYỆN CSM</span>
            </div>
        </div>
        <div class="visual-decoration"></div>
    </div>

    <div class="hero-index">01 <span>/</span> 03</div>
</section>

<section class="intro-section">
    <div class="section-heading">
        <span>CHƯƠNG TRÌNH HUẤN LUYỆN</span>
        <h2>VỮNG KIẾN THỨC – CHẮC KỸ NĂNG</h2>
    </div>

    <div class="intro-grid">
        <article class="intro-card">
            <div class="card-number">01</div>
            <div class="card-icon">◈</div>
            <h3>KIẾN THỨC CƠ BẢN</h3>
            <p>Tìm hiểu lịch sử, đặc điểm và những kiến thức khái quát về súng AK.</p>
        </article>

        <article class="intro-card">
            <div class="card-number">02</div>
            <div class="card-icon">▦</div>
            <h3>NHẬN BIẾT CẤU TẠO</h3>
            <p>Quan sát hình ảnh trực quan và nhận biết tên gọi các bộ phận ở mức cơ bản.</p>
        </article>

        <article class="intro-card">
            <div class="card-number">03</div>
            <div class="card-icon">⬡</div>
            <h3>AN TOÀN HUẤN LUYỆN</h3>
            <p>Ghi nhớ nguyên tắc an toàn, chấp hành nghiêm quy định trong học tập và huấn luyện.</p>
        </article>

        <article class="intro-card">
            <div class="card-number">04</div>
            <div class="card-icon">✓</div>
            <h3>KIỂM TRA KIẾN THỨC</h3>
            <p>Củng cố nội dung đã học thông qua hệ thống câu hỏi trắc nghiệm.</p>
        </article>
    </div>
</section>

<section class="bottom-banner">
    <div>
        <span>TIỂU ĐOÀN 904 – LỮ ĐOÀN 88</span>
        <h2>CHỦ ĐỘNG HỌC TẬP, RÈN LUYỆN VÀ TIẾN BỘ</h2>
    </div>
    <a href="{{ route('lessons') }}">VÀO NỘI DUNG <span>→</span></a>
</section>
@endsection
