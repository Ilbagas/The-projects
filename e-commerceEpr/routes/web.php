<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homepageController;


Route::get('/',[homepageController::class,'index'])->name('homepage');



use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\registerController;

Route::get('/auth',[loginController::class,'showLoginForm']);

Route::post('/login',[LoginController::class,'login'])->name('login');

Route::post('/logout',[LoginController::class,'logout'])->name('logout');

Route::post('/register',[registerController::class,'register'])->name('register');

Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});



