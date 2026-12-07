<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GoogleSheetController;
use App\Http\Controllers\TgsxReportController;
use App\Http\Controllers\TgsxMonthlyComparisonController;
use App\Http\Controllers\TgsxEntryController;
use App\Http\Controllers\TgsxApprovalController;    
Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // Quản lý Google Sheets TGSX
    Route::get('/test-google-sheet', [
        GoogleSheetController::class,
        'test'
    ])->name('tgsx.test');

    Route::get('/quan-ly-tgsx', [
        GoogleSheetController::class,
        'index'
    ])->name('tgsx.google-sheets');

    Route::post('/quan-ly-tgsx/luu-hach-toan', [
        GoogleSheetController::class,
        'store'
    ])->name('tgsx.google-sheets.store');

    // Báo cáo và so sánh
    Route::get('/so-sanh-thang', [
        TgsxMonthlyComparisonController::class,
        'index'
    ])->name('tgsx.monthly-comparison');

    Route::get('/bao-cao-tgsx', [
        TgsxReportController::class,
        'index'
    ])->name('tgsx.reports');

    // Nhập liệu TGSX
    Route::get('/tgsx', [
        TgsxEntryController::class,
        'index'
    ])->name('tgsx.index');

    Route::post('/tgsx', [
        TgsxEntryController::class,
        'store'
    ])->name('tgsx.entry.store');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('admin.dashboard');
        });
// Quản lý phê duyệt TGSX
Route::middleware(['role:admin,c25'])->prefix('duyet-tgsx')->group(function () {

    Route::get('/', [
        TgsxApprovalController::class,
        'index'
    ])->name('tgsx.approvals.index');

    Route::post('/{rowNumber}/phe-duyet', [
        TgsxApprovalController::class,
        'approve'
    ])->whereNumber('rowNumber')
      ->name('tgsx.approvals.approve');

    Route::post('/{rowNumber}/tu-choi', [
        TgsxApprovalController::class,
        'reject'
    ])->whereNumber('rowNumber')
      ->name('tgsx.approvals.reject');
});
    // C25
    Route::middleware(['role:admin,c25'])
        ->prefix('c25')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('c25.dashboard');
            })->name('c25.dashboard');
        });

    // Các đơn vị nhập liệu
    Route::middleware(['role:unit'])
        ->prefix('unit')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('unit.dashboard');
            })->name('unit.dashboard');
        });

    // Hồ sơ cá nhân
    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');
});

require __DIR__.'/auth.php';