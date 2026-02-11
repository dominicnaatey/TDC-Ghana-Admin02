<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::get('/posts', [ApiController::class, 'posts']);
    Route::get('/posts/{post:slug}', [ApiController::class, 'post']);
    Route::get('/categories', [ApiController::class, 'categories']);
    Route::get('/projects', [ApiController::class, 'projects']);
    Route::get('/gallery', [ApiController::class, 'gallery']);
    Route::get('/management', [ApiController::class, 'management']);
    Route::get('/board-members', [ApiController::class, 'boardMembers']);
});

Route::post('/contact', [App\Http\Controllers\Api\ContactController::class, 'submit'])->middleware('throttle:contact');
