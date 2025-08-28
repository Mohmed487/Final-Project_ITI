<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\JobApiController;
use App\Http\Controllers\API\ApplicationApiController;
use App\Http\Controllers\API\AuthApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Public API routes
Route::prefix('v1')->group(function () {
    // Authentication
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);

    // Public job listings
    Route::get('/jobs', [JobApiController::class, 'index']);
    Route::get('/jobs/{job}', [JobApiController::class, 'show']);
    Route::get('/jobs/search', [JobApiController::class, 'search']);
    Route::get('/jobs/category/{category}', [JobApiController::class, 'byCategory']);
});

// Protected API routes
Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    // Authentication
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/user', [AuthApiController::class, 'user']);

    // Jobs (Employer only)
    Route::middleware(['role:employer'])->group(function () {
        Route::post('/jobs', [JobApiController::class, 'store']);
        Route::put('/jobs/{job}', [JobApiController::class, 'update']);
        Route::delete('/jobs/{job}', [JobApiController::class, 'destroy']);
        Route::get('/my-jobs', [JobApiController::class, 'myJobs']);
    });

    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationApiController::class, 'store']);
    Route::get('/my-applications', [ApplicationApiController::class, 'myApplications']);

    // Employer application management
    Route::middleware(['role:employer'])->group(function () {
        Route::get('/jobs/{job}/applications', [ApplicationApiController::class, 'jobApplications']);
        Route::patch('/applications/{application}/status', [ApplicationApiController::class, 'updateStatus']);
    });

    // Admin routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/jobs/pending', [JobApiController::class, 'pendingJobs']);
        Route::patch('/admin/jobs/{job}/approve', [JobApiController::class, 'approve']);
        Route::patch('/admin/jobs/{job}/reject', [JobApiController::class, 'reject']);
        Route::get('/admin/stats', [JobApiController::class, 'stats']);
    });
});
