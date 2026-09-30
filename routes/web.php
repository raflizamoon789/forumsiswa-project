<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// ── Guest (belum login) ──────────────────────────────────
Route::get('/', function () {
    return view('welcome'); // landing page
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ── Perlu login (auth) ───────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Komunitas — semua role bisa lihat, hanya Admin yang bisa kelola
    Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
    Route::get('/communities/{community}', [CommunityController::class, 'show'])->name('communities.show');
    Route::post('/communities/{community}/join', [CommunityController::class, 'join'])->name('communities.join');

    // Post & komentar & like — role Siswa
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::post('/communities/{community}/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/posts/{post}/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
    Route::post('/posts/{post}/report', [ReportController::class, 'store'])->name('posts.report');

    // Khusus Moderator — middleware role dibuat menyusul (poin Authorization)
    Route::middleware(['role:moderator,admin'])->group(function () {
        Route::get('/moderator/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/{report}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');
    });

    // Khusus Admin — middleware role dibuat menyusul (poin Authorization)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/communities/create', [CommunityController::class, 'create'])->name('communities.create');
        Route::post('/admin/communities', [CommunityController::class, 'store'])->name('communities.store');
        Route::get('/admin/communities/{community}/edit', [CommunityController::class, 'edit'])->name('communities.edit');
        Route::put('/admin/communities/{community}', [CommunityController::class, 'update'])->name('communities.update');
        Route::delete('/admin/communities/{community}', [CommunityController::class, 'destroy'])->name('communities.destroy');

        Route::get('/admin/reports', [ReportController::class, 'all'])->name('reports.all');
    });
});
