<?php

use App\Http\Controllers\ConfessionController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// 🏠 Halaman utama
Route::get('/', [NewsController::class, 'index'])->name('home');

// 👤 Halaman profil
Route::get('/profil', [PageController::class, 'profile'])->name('profile.index');

// 🖼️ Halaman Photobox
Route::get('/photobox', [PageController::class, 'photobox'])->name('photobox');

// 💬 Halaman Confession
Route::get('/confes', [ConfessionController::class, 'index'])->name('confes.index');
Route::post('/confes', [ConfessionController::class, 'store'])->name('confes.store');
Route::get('/confes/list', [ConfessionController::class, 'list'])->name('confes.list');
Route::delete('/confes/{id}', [ConfessionController::class, 'destroy'])->name('confes.destroy');

// 📰 Daftar berita per kategori (pakai slug kategori)
Route::get('/berita/{category:slug}', [NewsController::class, 'category'])->name('news.index');

// 📄 Detail berita berdasarkan kategori + slug berita
Route::get('/berita/{category:slug}/{slug}', [NewsController::class, 'show'])->name('news.show');
