<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaPengaduanController;
use App\Http\Controllers\AdminPengaduanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminSiswaController;

/*
|--------------------------------------------------------------------------
| Redirect Awal
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['loginManual', 'roleManual:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        Route::get('/pengaduan', [SiswaPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/create', [SiswaPengaduanController::class, 'create'])
            ->name('pengaduan.create');

        Route::post('/pengaduan', [SiswaPengaduanController::class, 'store'])
            ->name('pengaduan.store');

        Route::get('/pengaduan/{id}', [SiswaPengaduanController::class, 'show'])
            ->name('pengaduan.show');

        Route::delete('/pengaduan/{id}', [SiswaPengaduanController::class, 'delete'])
            ->name('pengaduan.delete');
    });


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['loginManual', 'roleManual:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/{id}', [AdminPengaduanController::class, 'show'])
            ->name('pengaduan.show');

        Route::put('/pengaduan/{id}', [AdminPengaduanController::class, 'update'])
            ->name('pengaduan.update');

        Route::get('/siswa', [AdminSiswaController::class, 'index'])
            ->name('siswa.index');
    });