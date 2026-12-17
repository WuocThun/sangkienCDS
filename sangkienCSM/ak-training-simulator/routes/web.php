<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LessonController;


Route::get('/', function () {
    return view('pages.home');
})->name('home');
Route::get('/bai-hoc', [LessonController::class, 'index'])
    ->name('lessons');

// Chi tiết bài học
Route::get('/bai-hoc/{slug}', [LessonController::class, 'show'])
    ->name('lesson.detail');

Route::view('/mo-phong-3d', 'pages.simulator.index')
    ->name('simulator.index');
    Route::view('/mo-phong-2d', 'pages.simulator.viewer-2d')
    ->name('simulator.2d');