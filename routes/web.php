<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::middleware('authCheck')->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('leaves', LeaveController::class);
    Route::resource('roles', RolesController::class);
    Route::get('/users-leaves', [LeaveController::class, 'updatedLeaves'])->name('users.leaves');
    Route::post('/update-leaves-status/{id}', [LeaveController::class, 'updateLeaveStatus'])->name('leave.update');
    Route::get('/download-leave-list', [LeaveController::class, 'downloadLeaveList'])->name('download.leaves');
    Route::get('/leave-history', [LeaveController::class, 'leaveHistory'])->name('leave.history');
    Route::get('/pending-leaves', [LeaveController::class, 'userPendingLeaves'])->name('leave.pending');
    Route::get('/data-tables-leaves', [LeaveController::class, 'paginateLeaveData'])->name('datatable.leaves');
    Route::get('/index', [DashboardController::class, 'dashboard'])->name('dashboard');
});

Route::get('/set-passwod/{token}', [AuthController::class, 'setPassword'])->name('set.password');
Route::post('/store-password/{token}', [AuthController::class, 'storePassword'])->name('store.password');
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/signin', [AuthController::class, 'signin'])->name('signin');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
