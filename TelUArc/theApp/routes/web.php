<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::get('/', [App\Http\Controllers\LandingPageController::class, 'index']);

// Halaman login & register
Route::get('/auth', [AuthController::class, 'showAuthForm'])->name('auth.form');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Proses register
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Artwork routes
Route::get('artworks', [ArtworkController::class, 'index']);
Route::get('artworks/{id}', [ArtworkController::class, 'show']);
Route::post('artworks', [ArtworkController::class, 'store']);
Route::put('artworks/{id}', [ArtworkController::class, 'update']);
Route::delete('artworks/{id}', [ArtworkController::class, 'destroy']);

// Bookmark routes
Route::get('bookmarks', [BookmarkController::class, 'index']);
Route::post('bookmarks', [BookmarkController::class, 'store']);
Route::delete('bookmarks/{id}', [BookmarkController::class, 'destroy']);
Route::delete('bookmarks', [BookmarkController::class, 'clearAll']);

// Comment routes
Route::get('artworks/{id}/comments', [CommentController::class, 'index']);
Route::post('comments', [CommentController::class, 'store']);
Route::delete('comments/{id}', [CommentController::class, 'destroy']);

// Like routes
Route::post('likes', [LikeController::class, 'store']);
Route::delete('likes/{id}', [LikeController::class, 'destroy']);

// User routes
Route::get('users/{id}', [UserController::class, 'show']);
Route::put('user', [UserController::class, 'update']);