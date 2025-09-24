<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\dashboardController as ControllersDashboardController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard',[ControllersDashboardController::class,'index'])->name('dashboard');

 Route::get('/tasks', [TaskController::class, 'index']);
   Route::post('/tasks', [TaskController::class, 'store']);
   Route::get('/tasks/{id}', [TaskController::class, 'show']);
   Route::put('/tasks/{id}', [TaskController::class, 'update']);
   Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
