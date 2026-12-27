<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TryoutController;
use Illuminate\Support\Facades\Route;

// Beranda & Panduan Passing Grade
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/passing-grade-cpns', [HomeController::class, 'passingGrade'])->name('passing-grade');

// Peta Misi & Pillar Kategori CPNS
Route::get('/peta-misi', [CategoryController::class, 'questMap'])->name('quest-map');
Route::get('/twk', [CategoryController::class, 'show'])->defaults('category', 'twk')->name('category.twk');
Route::get('/tiu', [CategoryController::class, 'show'])->defaults('category', 'tiu')->name('category.tiu');
Route::get('/tkp', [CategoryController::class, 'show'])->defaults('category', 'tkp')->name('category.tkp');
Route::get('/skb', [CategoryController::class, 'show'])->defaults('category', 'skb')->name('category.skb');
Route::get('/kategori/{category:slug}', [CategoryController::class, 'show'])->name('category.show');

// Latihan Stage per Topik
Route::get('/latihan/{category:slug}/{topic:slug}', [QuizController::class, 'topicLanding'])
    ->scopeBindings()
    ->name('quiz.topic');
Route::post('/latihan/{category:slug}/{topic:slug}/mulai', [QuizController::class, 'startStage'])
    ->scopeBindings()
    ->middleware('throttle:quiz-start')
    ->name('quiz.start');
Route::get('/sesi/{attempt:uuid}', [QuizController::class, 'play'])->name('quiz.play');
Route::get('/sesi/{attempt:uuid}/hasil', [QuizController::class, 'result'])->name('quiz.result');

// Simulasi Tryout CAT BKN 110 Soal
Route::get('/tryout-cat-cpns', [TryoutController::class, 'lobby'])->name('tryout.lobby');
Route::post('/tryout-cat-cpns/mulai', [TryoutController::class, 'start'])
    ->middleware('throttle:quiz-start')
    ->name('tryout.start');
Route::get('/tryout-cat-cpns/arena/{attempt:uuid}', [TryoutController::class, 'arena'])->name('tryout.arena');
Route::get('/tryout-cat-cpns/hasil/{attempt:uuid}', [TryoutController::class, 'result'])->name('tryout.result');

// Materi & Rangkuman SEO
Route::get('/materi', [MaterialController::class, 'index'])->name('materials.index');
Route::get('/materi/{category:slug}/{material:slug}', [MaterialController::class, 'show'])->name('materials.show');

// Perpustakaan Arsip CPNS (/mnt/D/CPNS)
Route::get('/arsip', [LibraryController::class, 'index'])->name('library.index');
Route::get('/arsip/{resource:slug}', [LibraryController::class, 'show'])->name('library.show');
Route::get('/arsip/{resource:slug}/berkas', [LibraryController::class, 'stream'])
    ->middleware('throttle:library-stream')
    ->name('library.stream');

// Gamifikasi: Peringkat & Profil
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/profil', [ProfileController::class, 'show'])->name('profile');

// Autentikasi
Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])
        ->middleware('throttle:auth-login')
        ->name('login.submit');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])
        ->middleware('throttle:auth-register')
        ->name('register.submit');
});

Route::post('/keluar', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// SEO Crawlability
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
