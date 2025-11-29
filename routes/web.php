<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\CatatanController;
use App\Http\Controllers\Admin\PasswordController;

Route::get('/', function () {
    return redirect('/login');
});
// })->middleware('guest');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function(){
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
});

Route::middleware('auth')->group(function(){
    Route::resource('/admin/kategori', App\Http\Controllers\Admin\KategoriController::class);
});

Route::middleware('auth')->group(function(){
    Route::resource('/admin/catatan', App\Http\Controllers\Admin\CatatanController::class);
});

Route::middleware(['auth'])->group(function () {
    // tampilkan form change password
    Route::get('/admin/change-password', [PasswordController::class, 'edit'])->name('admin.password.edit');

    // simpan password baru ke database
    Route::put('/admin/change-password', [PasswordController::class, 'update'])->name('password.update');
});



require __DIR__.'/auth.php';
