
@extends('layouts.app')

@section('content')
<div class="ak2d-page">
    <div class="ak2d-header">
        <div>
            <span class="ak2d-label">TIỂU ĐOÀN 904 · LỮ ĐOÀN 88</span>
            <h1>NHẬN DIỆN CẤU TẠO AK – 2D</h1>
            <p>Quan sát hình ảnh và tìm hiểu đặc điểm nhận biết từng bộ phận.</p>
        </div>

        <div class="ak2d-switch">
            <a href="{{ route('simulator.index') }}">3D</a>
            <a class="active" href="{{ route('simulator.2d') }}">2D</a>
        </div>
    </div>

    <div class="ak2d-layout">
        <section class="ak2d-viewer">
            <div class="ak2d-toolbar">
                <strong>BẢNG HÌNH ẢNH 2D</strong>
                <div>
                    <button type="button" id="zoomOut">−</button>
                    <button type="button" id="zoomIn">+</button>
                    <button type="button" id="zoomReset">Đặt lại</button>
                </div>
            </div>

            <div class="ak2d-canvas" id="imageCanvas">
                <div class="ak2d-parts" id="partsGrid">
                    @php
                        $parts = [
                            ['ak47-carrier', 'Carrier'],
                            ['ak47-dustcover', 'Dustcover'],
                            ['ak47-frame', 'Frame'],
                            ['ak47-gastube', 'Gastube'],
                            ['ak47-mag', 'Mag'],
                            ['ak47-rod', 'Rod'],
                            ['ak47-safety', 'Safety'],
                            ['ak47-trigger', 'Trigger'],
                        ];
                    @endphp

                    @foreach ($parts as $part)
                        <button class="ak2d-part"
                                type="button"
                                data-name="{{ $part[1] }}"
                                data-image="{{ asset('images/ak/2d/'.$part[0].'.png') }}">
                            <div class="ak2d-image">
                                <img src="{{ asset('images/ak/2d/'.$part[0].'.png') }}"
                                     alt="{{ $part[1] }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span class="ak2d-missing">CHƯA CÓ ẢNH</span>
                            </div>
                            <span>{{ $part[1] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="ak2d-info">
            <span class="ak2d-label">THÔNG TIN NHẬN DIỆN</span>
            <h2 id="partName">Chọn một hình ảnh</h2>
            <div class="ak2d-preview" id="partPreview">
                <span>Chưa chọn chi tiết</span>
            </div>
            <p id="partDescription">
                Nhấn vào từng hình ảnh để xem ảnh phóng to và thông tin nhận diện.
            </p>
            <button type="button" id="closePreview">Bỏ chọn</button>
        </aside>
    </div>
</div>
<script>
    
document.addEventListener('DOMContentLoaded', () => {
    const parts = document.querySelectorAll('.ak2d-part');
    const grid = document.getElementById('partsGrid');
    const preview = document.getElementById('partPreview');
    const name = document.getElementById('partName');
    const description = document.getElementById('partDescription');

    let zoom = 1;

    parts.forEach((part) => {
        part.addEventListener('click', () => {
            parts.forEach(item => item.classList.remove('selected'));
            part.classList.add('selected');

            const image = part.dataset.image;
            const title = part.dataset.name;

            name.textContent = title;
            preview.innerHTML = '';

            const img = document.createElement('img');
            img.src = image;
            img.alt = title;
            preview.appendChild(img);

            description.textContent =
                'Hình ảnh nhận diện: ' + title +
                '. Nội dung chú thích chi tiết sẽ được bổ sung theo tài liệu huấn luyện được phê duyệt.';
        });
    });

    document.getElementById('zoomIn').addEventListener('click', () => {
        zoom = Math.min(zoom + 0.1, 1.8);
        grid.style.transform = `scale(${zoom})`;
    });

    document.getElementById('zoomOut').addEventListener('click', () => {
        zoom = Math.max(zoom - 0.1, 0.6);
        grid.style.transform = `scale(${zoom})`;
    });

    document.getElementById('zoomReset').addEventListener('click', () => {
        zoom = 1;
        grid.style.transform = 'scale(1)';
    });

    document.getElementById('closePreview').addEventListener('click', () => {
        parts.forEach(item => item.classList.remove('selected'));
        name.textContent = 'Chọn một hình ảnh';
        preview.innerHTML = '<span>Chưa chọn chi tiết</span>';
        description.textContent =
            'Nhấn vào từng hình ảnh để xem ảnh phóng to và thông tin nhận diện.';
    });
});

</script>
<style>
    
.ak2d-page {
    max-width: 1450px;
    margin: auto;
    padding: 30px 20px 60px;
    color: #183326;
}

.ak2d-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}

.ak2d-label {
    color: #27804e;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.ak2d-header h1 {
    margin: 8px 0;
    font-size: clamp(23px, 3vw, 34px);
    font-weight: 900;
}

.ak2d-header p {
    color: #718078;
}

.ak2d-switch {
    display: flex;
    gap: 5px;
    padding: 5px;
    border-radius: 10px;
    background: #e9efe9;
}

.ak2d-switch a {
    padding: 10px 22px;
    border-radius: 7px;
    color: #31513e;
    text-decoration: none;
    font-weight: 800;
}

.ak2d-switch a.active {
    color: white;
    background: #17663d;
}

.ak2d-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 310px;
    gap: 20px;
}

.ak2d-viewer,
.ak2d-info {
    background: white;
    border: 1px solid #dce6de;
    border-radius: 15px;
    overflow: hidden;
}

.ak2d-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid #e5ebe6;
}

.ak2d-toolbar button,
#closePreview {
    border: 1px solid #d4dfd6;
    background: white;
    color: #22573a;
    border-radius: 7px;
    padding: 8px 12px;
    cursor: pointer;
}

.ak2d-canvas {
    min-height: 560px;
    padding: 22px;
    overflow: auto;
    background-color: #f4f7f4;
    background-image: radial-gradient(#d5dfd7 1px, transparent 1px);
    background-size: 18px 18px;
}

.ak2d-parts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    transform-origin: top center;
    transition: transform .2s ease;
}

.ak2d-part {
    min-width: 0;
    padding: 12px;
    border: 1px solid #dbe5dc;
    border-radius: 12px;
    background: white;
    cursor: pointer;
    color: #244d35;
    font-weight: 800;
    text-align: center;
}

.ak2d-part:hover,
.ak2d-part.selected {
    border-color: #25814c;
    box-shadow: 0 0 0 2px #25814c22;
}

.ak2d-image {
    height: 150px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 10px;
    background: #f5f7f5;
    border-radius: 8px;
    overflow: hidden;
}

.ak2d-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.ak2d-missing {
    display: none;
    align-items: center;
    justify-content: center;
    color: #9a6b36;
    font-size: 12px;
}

.ak2d-info {
    padding: 22px;
    align-self: start;
}

.ak2d-info h2 {
    font-size: 23px;
    margin: 12px 0;
}

.ak2d-preview {
    height: 210px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f3f6f3;
    border-radius: 10px;
    overflow: hidden;
    color: #89958c;
}

.ak2d-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.ak2d-info p {
    color: #718078;
    line-height: 1.7;
    font-size: 14px;
}

@media (max-width: 850px) {
    .ak2d-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 520px) {
    .ak2d-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .ak2d-parts {
        grid-template-columns: 1fr;
    }
}

    </style>
@endsection
