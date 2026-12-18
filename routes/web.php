<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PracticeAreaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\LawyerController;
use App\Http\Middleware\SetLanguage;

$pages = function () {
    // Trang chủ
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Trang giới thiệu
    Route::get('/gioi-thieu', [AboutController::class, 'index'])->name('about');

    // Lĩnh vực hoạt động
    Route::get('/linh-vuc-hoat-dong', [PracticeAreaController::class, 'index'])->name('practice-areas');
    Route::get('/linh-vuc-hoat-dong/{slug}', [PracticeAreaController::class, 'show'])->name('practice-areas.show');

    // Kiến thức pháp lý và bài viết
    Route::get('/kien-thuc-phap-ly', [NewsController::class, 'show'])->name('news');
    Route::get('/kien-thuc-phap-ly/{slug}', [NewsController::class, 'show'])->name('news.category');

    Route::get('/bai-viet/{slug}', [PostController::class, 'show'])->name('post-detail');

    // Đội ngũ luật sư
    Route::get('/doi-ngu-luat-su', [LawyerController::class, 'index'])->name('team');

    // Liên hệ
    Route::view('/lien-he', 'pages.contact')->name('contact');
};

Route::middleware(SetLanguage::class)->group(function () use ($pages) {
    $pages();
    Route::prefix('en')->name('en.')->group($pages);
});
