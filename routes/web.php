<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PracticeAreaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/gioi-thieu', 'pages.about')->name('about');

Route::get('/linh-vuc-hoat-dong', [PracticeAreaController::class, 'index'])->name('practice-areas');

Route::get('/linh-vuc-hoat-dong/{slug}', [PracticeAreaController::class, 'show'])->name('practice-areas.show');

Route::get('/tin-tuc-va-kien-thuc-phap-luat', [NewsController::class, 'show'])->name('news');
Route::get('/tin-tuc-va-kien-thuc-phap-luat/{slug}', [NewsController::class, 'show'])->name('news.category');

Route::get('/bai-viet/{slug}', [ArticleController::class, 'show'])->name('article-detail');
Route::redirect('/bai-viet-chi-tiet', '/tin-tuc-va-kien-thuc-phap-luat');

Route::get('/doi-ngu-luat-su', [TeamController::class, 'index'])->name('team');

Route::view('/lien-he', 'pages.contact')->name('contact');
