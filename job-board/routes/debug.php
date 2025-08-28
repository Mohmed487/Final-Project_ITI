<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Debug route to check user role
Route::get('/debug/user', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return response()->json([
            'authenticated' => true,
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'can_create_jobs' => $user->role === 'employer',
            'middleware_roles' => ['employer'],
        ]);
    } else {
        return response()->json([
            'authenticated' => false,
            'message' => 'User not logged in'
        ]);
    }
})->name('debug.user');

// Test route for jobs.create without middleware
Route::get('/debug/jobs-create', function () {
    return view('jobs.create');
})->name('debug.jobs.create');
