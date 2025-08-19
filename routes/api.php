<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaveController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/index', [LeaveController::class, 'index']);
    Route::get('/pending-leaves', [LeaveController::class, 'pendingLeaves']);
    Route::post('/request-leave', [LeaveController::class, 'store']);
    Route::get('/updated-leaves', [LeaveController::class, 'updatedLeaves']);
    Route::get('/leave-history', [LeaveController::class, 'leaveHistory']);
    Route::get('/cancel-leave/{id}', [LeaveController::class, 'cancelLeave']);
    Route::put('/edit-leave/{leaf}', [LeaveController::class, 'editLeave']);
    Route::patch('/update-leave-status/{id}', [LeaveController::class, 'updateLeaveStatus']);
    Route::get('/show-leave/{id}', [LeaveController::class, 'showLeave']);
});
Route::post('/login', [AuthController::class, 'login']);
