<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GoogleSheetController;
use App\Http\Controllers\TgsxReportController;
use App\Http\Controllers\TgsxMonthlyComparisonController;
use App\Http\Controllers\TgsxEntryController;
use App\Http\Controllers\TgsxApprovalController;

/*
|--------------------------------------------------------------------------
| TRANG CHỦ
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| CÁC CHỨC NĂNG YÊU CẦU ĐĂNG NHẬP
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 1. DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | 2. QUẢN LÝ GOOGLE SHEETS TGSX
    |--------------------------------------------------------------------------
    */

    // Kiểm tra kết nối Google Sheets API
    Route::get('/test-google-sheet', [
        GoogleSheetController::class,
        'test'
    ])->name('tgsx.test');

    // Trang quản lý hạch toán TGSX
    Route::get('/quan-ly-tgsx', [
        GoogleSheetController::class,
        'index'
    ])->name('tgsx.google-sheets');

    // Gửi phiếu hạch toán chờ duyệt
    Route::post('/quan-ly-tgsx/store', [
        GoogleSheetController::class,
        'store'
    ])->name('tgsx.store');

    // Giữ tương thích với đường dẫn lưu hạch toán cũ
    Route::post('/quan-ly-tgsx/luu-hach-toan', [
        GoogleSheetController::class,
        'store'
    ])->name('tgsx.google-sheets.store');


    /*
    |--------------------------------------------------------------------------
    | 3. NHẬP LIỆU TGSX
    |--------------------------------------------------------------------------
    */

    Route::get('/tgsx', [
        TgsxEntryController::class,
        'index'
    ])->name('tgsx.index');

    Route::post('/tgsx', [
        TgsxEntryController::class,
        'store'
    ])->name('tgsx.entry.store');


    /*
    |--------------------------------------------------------------------------
    | 4. BÁO CÁO VÀ THỐNG KÊ
    |--------------------------------------------------------------------------
    */

    // So sánh kết quả tăng gia theo tháng
    Route::get('/so-sanh-thang', [
        TgsxMonthlyComparisonController::class,
        'index'
    ])->name('tgsx.monthly-comparison');

    // Báo cáo tổng hợp TGSX
    Route::get('/bao-cao-tgsx', [
        TgsxReportController::class,
        'index'
    ])->name('tgsx.reports');


    /*
    |--------------------------------------------------------------------------
    | 5. QUẢN LÝ PHÊ DUYỆT TGSX
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin,c25'])
        ->prefix('duyet-tgsx')
        ->name('tgsx.approvals.')
        ->group(function () {

            // Danh sách phiếu chờ duyệt
            Route::get('/', [
                TgsxApprovalController::class,
                'index'
            ])->name('index');

            // Phê duyệt phiếu
            Route::post('/{rowNumber}/phe-duyet', [
                TgsxApprovalController::class,
                'approve'
            ])->whereNumber('rowNumber')
              ->name('approve');

            // Từ chối phiếu
            Route::post('/{rowNumber}/tu-choi', [
                TgsxApprovalController::class,
                'reject'
            ])->whereNumber('rowNumber')
              ->name('reject');

        });


    /*
    |--------------------------------------------------------------------------
    | 6. QUẢN TRỊ HỆ THỐNG - ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | 7. QUẢN LÝ ĐẠI ĐỘI 25
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin,c25'])
        ->prefix('c25')
        ->name('c25.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('c25.dashboard');
            })->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | 8. CÁC ĐƠN VỊ NHẬP LIỆU
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:unit'])
        ->prefix('unit')
        ->name('unit.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('unit.dashboard');
            })->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | 9. QUẢN LÝ HỒ SƠ CÁ NHÂN
    |--------------------------------------------------------------------------
    */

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

/*
|--------------------------------------------------------------------------
| XÁC THỰC TÀI KHOẢN
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
