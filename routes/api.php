<?php

use App\Http\Controllers\Api\V1\{AuthController, ProjectController, TaskController, TimeEntryController};
use Illuminate\Support\Facades\Route;

// Health check
Route::get('v1/health', fn () => response()->json(['status' => 'ok', 'service' => 'projects-platform']));

Route::prefix('v1/auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::prefix('v1')->middleware(['auth:api', 'throttle:60,1'])->group(function () {
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/refresh', [AuthController::class, 'refresh']);

    // Projects
    Route::apiResource('projects', ProjectController::class);
    Route::patch('projects/{id}/transition', [ProjectController::class, 'transition']);
    Route::post('projects/{id}/members', [ProjectController::class, 'addMember']);
    Route::delete('projects/{id}/members', [ProjectController::class, 'removeMember']);
    Route::get('projects/{id}/dashboard', [ProjectController::class, 'dashboard']);

    // Tasks
    Route::apiResource('tasks', TaskController::class);
    Route::patch('tasks/{id}/transition', [TaskController::class, 'transition']);

    // Time Entries
    Route::get('time-entries', [TimeEntryController::class, 'index']);
    Route::post('time-entries', [TimeEntryController::class, 'store']);
    Route::delete('time-entries/{id}', [TimeEntryController::class, 'destroy']);
    Route::patch('time-entries/{id}/approve', [TimeEntryController::class, 'approve'])->middleware('role:admin|manager');
    Route::patch('time-entries/{id}/reject', [TimeEntryController::class, 'reject'])->middleware('role:admin|manager');
    Route::get('time-entries/report', [TimeEntryController::class, 'userReport']);
    Route::get('time-entries/export', [TimeEntryController::class, 'exportCsv']);
});
