
@extends('layouts.app')

@section('content')
<div class="lesson-page">

    <section class="lesson-hero">
        <div class="lesson-container">
            <div class="lesson-eyebrow">Tiểu đoàn 904 · Lữ đoàn 88</div>

            <h1>CHƯƠNG TRÌNH HUẤN LUYỆN</h1>

            <p>
                Hệ thống bài học dành cho chiến sĩ mới.
                Chủ động học tập, củng cố kiến thức và kiểm tra kết quả huấn luyện.
            </p>
        </div>
    </section>

    <section class="lesson-section">

        <div class="lesson-section-heading">
            <div>
                <div class="lesson-eyebrow" style="color:#166534">
                    NỘI DUNG ĐÀO TẠO
                </div>
                <h2>Danh sách bài học</h2>
            </div>

            <div class="lesson-count">
                {{ $lessons->count() }} bài học
            </div>
        </div>

        @if ($lessons->isEmpty())
            <div class="lesson-empty">
                <h3>Chưa có bài học</h3>
                <p>Nội dung huấn luyện hiện chưa được cập nhật.</p>
            </div>
        @else
            <div class="lesson-grid">
                @foreach ($lessons as $index => $lesson)
                    <a href="{{ route('lesson.detail', $lesson->slug) }}"
                       class="lesson-card">

                        <div class="lesson-card-cover">
                            @if ($lesson->thumbnail)
                                <img src="{{ asset($lesson->thumbnail) }}"
                                     alt="{{ $lesson->title }}">
                            @else
                                <span class="lesson-number">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="lesson-unit">
                                    TIỂU ĐOÀN 904
                                </span>
                            @endif

                            <span class="lesson-tag">
                                BÀI {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <div class="lesson-card-body">
                            <h3>{{ $lesson->title }}</h3>

                            <p>
                                {{ $lesson->description ?: 'Nội dung kiến thức và hướng dẫn học tập dành cho chiến sĩ mới.' }}
                            </p>

                            <div class="lesson-card-footer">
                                <span>{{ $lesson->topics_count }} chủ đề</span>
                                <span class="lesson-card-action">VÀO HỌC →</span>
                            </div>
                        </div>

                    </a>
                @endforeach
            </div>
        @endif

    </section>
</div>
@endsection
