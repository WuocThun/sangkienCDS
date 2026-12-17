<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\View\View;

class LessonController extends Controller
{
    /**
     * Hiển thị danh sách bài học.
     */
    public function index(): View
    {
        $lessons = Lesson::query()
            ->where('is_active', true)
            ->withCount([
                'topics' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->orderBy('sort_order')
            ->get();

        return view('pages.lessons', compact('lessons'));
    }

    /**
     * Hiển thị chi tiết một bài học.
     */
    public function show(string $slug): View
    {
        $lesson = Lesson::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'topics' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->firstOrFail();

        return view('pages.lesson-detail', compact('lesson'));
    }
}
