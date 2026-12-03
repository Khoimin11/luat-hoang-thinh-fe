<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PracticeAreaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;

// Trang chủ và giới thiệu
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/gioi-thieu', 'pages.about')->name('about');

// Lĩnh vực hoạt động
Route::get('/linh-vuc-hoat-dong', [PracticeAreaController::class, 'index'])->name('practice-areas');
Route::get('/linh-vuc-hoat-dong/{slug}', [PracticeAreaController::class, 'show'])->name('practice-areas.show');

// Kiến thức pháp lý và bài viết
Route::get('/kien-thuc-phap-ly', [NewsController::class, 'show'])->name('news');
Route::get('/kien-thuc-phap-ly/{slug}', [NewsController::class, 'show'])->name('news.category');

Route::get('/bai-viet/{slug}', [ArticleController::class, 'show'])->name('article-detail');

// Đội ngũ luật sư
Route::get('/doi-ngu-luat-su', [TeamController::class, 'index'])->name('team');

// Liên hệ
Route::view('/lien-he', 'pages.contact')->name('contact');
