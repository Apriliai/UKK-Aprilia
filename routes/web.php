<?php

use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminAspirasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', [AspirasiController::class, 'dashboard'])->name('home');

    Route::get('/aspirasi/create', [AspirasiController::class, 'create'])->name('aspirasi.create');
    Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
    Route::get('/aspirasi', [AspirasiController::class, 'history'])->name('aspirasi.history');
    Route::get('/aspirasi/{aspirasi}/edit', [AspirasiController::class, 'edit'])->name('aspirasi.edit');
    Route::put('/aspirasi/{aspirasi}', [AspirasiController::class, 'update'])->name('aspirasi.update');
    Route::delete('/aspirasi/{aspirasi}', [AspirasiController::class, 'destroy'])->name('aspirasi.destroy');
    Route::get('/aspirasi/status', [AspirasiController::class, 'status'])->name('aspirasi.status');
    Route::get('/aspirasi/feedback', [AspirasiController::class, 'feedback'])->name('aspirasi.feedback');
    Route::get('/aspirasi/progress', [AspirasiController::class, 'progress'])->name('aspirasi.progress');
});

Route::prefix('admin')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', function() {
            return redirect()->route('login');
        })->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('/aspirasi', AdminAspirasiController::class, ['names' => 'admin.aspirasi'])->only(['index', 'edit', 'update', 'destroy']);
        Route::get('/aspirasi-history', [AdminAspirasiController::class, 'history'])->name('admin.aspirasi.history');
        Route::get('/aspirasi-progress', [AdminAspirasiController::class, 'progress'])->name('admin.aspirasi.progress');
    });
});
