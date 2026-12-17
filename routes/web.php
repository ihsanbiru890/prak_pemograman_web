<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Hanya tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (hanya pengguna login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Hanya pengguna login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('articles', ArticleController::class)->except(['show']);
});

// Modul 4: To-Do List (CRUD Task) + latihan
Route::redirect('/todo', '/tasks');
Route::resource('tasks', TaskController::class)->except(['show']);
Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

// Latihan 7.3: CRUD Kategori Tugas
Route::resource('categories', CategoryController::class)->except(['show']);

// Detail artikel bersifat publik. WAJIB ditulis SETELAH Route::resource(),
// agar URL /articles/create tidak dianggap sebagai /articles/{article}.
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
