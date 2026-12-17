
@extends('layouts.app')

@section('content')
<div class="lesson-page">

    <section class="lesson-detail-hero">
        <div class="lesson-container">

            <a href="{{ route('lessons') }}" class="lesson-back">
                ← QUAY LẠI DANH SÁCH BÀI HỌC
            </a>

            <div class="lesson-eyebrow" style="margin-top:30px">
                TIỂU ĐOÀN 904 · LỮ ĐOÀN 88
            </div>

            <h1 class="lesson-detail-title">
                {{ $lesson->title }}
            </h1>

            @if ($lesson->description)
                <p class="lesson-detail-description">
                    {{ $lesson->description }}
                </p>
            @endif

            <div class="lesson-detail-meta">
                <span class="lesson-meta-item">
                    {{ $lesson->topics->count() }} CHỦ ĐỀ HỌC TẬP
                </span>

                <span class="lesson-meta-item">
                    CHƯƠNG TRÌNH CHIẾN SĨ MỚI
                </span>
            </div>

        </div>
    </section>

    <section class="lesson-section">

        <div class="lesson-section-heading">
            <div>
                <div class="lesson-eyebrow" style="color:#166534">
                    CHƯƠNG TRÌNH HỌC TẬP
                </div>

                <h2>Nội dung bài học</h2>
            </div>
        </div>

        @forelse ($lesson->topics as $index => $topic)
            <div class="lesson-topic-list">
                <article class="lesson-topic">

                    <div class="lesson-topic-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <div class="lesson-topic-content">
                        <h3>{{ $topic->title }}</h3>

                        @if ($topic->content)
                            <p>{{ $topic->content }}</p>
                        @else
                            <p>Nội dung chủ đề đang được cập nhật.</p>
                        @endif

                        @if ($topic->image)
                            <img
                                src="{{ asset($topic->image) }}"
                                alt="{{ $topic->title }}"
                                class="lesson-topic-image"
                            >
                        @endif
                    </div>

                </article>
            </div>
        @empty
            <div class="lesson-empty">
                <h3>Bài học chưa có chủ đề</h3>
                <p>Nội dung sẽ được cập nhật sau.</p>
            </div>
        @endforelse

        <a href="{{ route('lessons') }}" class="lesson-return">
            ← TRỞ VỀ DANH SÁCH BÀI HỌC
        </a>

    </section>
</div>
@endsection
