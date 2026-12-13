<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'dashboard'])->name('dashboard');
Route::patch('/tasks/{task}/status', [TaskController::class, 'status'])->name('tasks.status');
Route::resource('tasks', TaskController::class);
