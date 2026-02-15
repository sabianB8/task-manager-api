<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/tasks', [TaskController::class, 'getAllTasks']);
Route::post('/tasks', [TaskController::class, 'createTask']);
Route::get('/tasks/{task}', [TaskController::class, 'getTaskById']);
Route::put('/tasks/{task}', [TaskController::class, 'updateTask']);
Route::delete('/tasks/{task}', [TaskController::class, 'deleteTask']);