<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/posts', [PublicController::class, 'posts'])->name('posts.index');
Route::get('/posts/{post:slug}', [PublicController::class, 'post'])->name('posts.show');
Route::get('/management', [PublicController::class, 'management'])->name('management.index');
Route::get('/board-members', [PublicController::class, 'boardMembers'])->name('board-members.index');

Route::get('/admin/logout-action', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('filament.admin.auth.logout.get');
