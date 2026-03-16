<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\TaskController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::get('/tasks/{task}/ai-summary', [TaskController::class, 'getAiSummary']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
});
