<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleSheetController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-google-sheet', [
    GoogleSheetController::class,
    'test'
]);
Route::get('/quan-ly-tgsx', [
    GoogleSheetController::class,
    'index'
])->name('tgsx.google-sheets');
Route::post('/quan-ly-tgsx/luu-hach-toan', [
    GoogleSheetController::class,
    'store'
])->name('tgsx.store');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Admin
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });

    // C25
    Route::middleware(['role:admin,c25'])->prefix('c25')->group(function () {
        Route::get('/dashboard', function () {
            return view('c25.dashboard');
        })->name('c25.dashboard');
    });

    // Các đơn vị nhập liệu
    Route::middleware(['role:unit'])->prefix('unit')->group(function () {
        Route::get('/dashboard', function () {
            return view('unit.dashboard');
        })->name('unit.dashboard');
    });

});
use App\Http\Controllers\TgsxEntryController;

Route::middleware(['auth'])->group(function () {

    Route::get('/tgsx', [TgsxEntryController::class, 'index'])
        ->name('tgsx.index');

    Route::post('/tgsx', [TgsxEntryController::class, 'store'])
        ->name('tgsx.store');

});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
