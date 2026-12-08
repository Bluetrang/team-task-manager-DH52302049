<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'Team Task Manager API is running'
    ]);
});

Route::apiResource('tasks', TaskController::class);
