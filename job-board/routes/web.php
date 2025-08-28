<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Debug routes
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
    if (!Auth::check()) {
        return redirect('/login')->with('error', 'Please login first');
    }

    $user = Auth::user();
    if ($user->role !== 'employer') {
        return response()->view('errors.role-error', [
            'current_role' => $user->role,
            'required_role' => 'employer',
            'user' => $user
        ], 403);
    }

    return view('jobs.create');
})->name('debug.jobs.create');

// Route to fix user role
Route::get('/fix-my-role', function () {
    if (!Auth::check()) {
        return redirect('/login')->with('error', 'Please login first');
    }

    $user = Auth::user();

    // Update using Eloquent
    $userModel = \App\Models\User::find($user->id);
    $userModel->role = 'employer';
    $userModel->save();

    // Refresh the auth user
    Auth::logout();

    return redirect('/login')->with('success', 'تم تحديث صلاحياتك لتصبح Employer! قم بتسجيل الدخول مرة أخرى.');
})->name('fix.role');

// Quick fix route - no logout required
Route::get('/make-me-employer', function () {
    if (!Auth::check()) {
        return 'Please login first!';
    }

    $user = Auth::user();
    $userModel = \App\Models\User::find($user->id);
    $userModel->role = 'employer';
    $userModel->save();

    return 'Done! Your role is now: employer. <a href="/jobs/create">Try creating a job now</a>';
})->name('make.employer');

// Temporary profile update route
Route::post('/employer/profile-temp', function (\Illuminate\Http\Request $request) {
    if (!Auth::check()) {
        return redirect('/login');
    }

    return redirect()->back()->with('success', 'Profile information received! Database connection needed for permanent save.');
})->name('employer.profile.update.temp');

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/demo-accounts', function () {
    return view('auth.demo-accounts');
})->name('demo.accounts');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Demo routes for authenticated users (will be implemented later)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/candidate', function () {
        return view('dashboard.candidate');
    })->name('candidate.dashboard');

    Route::get('/dashboard/employer', function () {
        return view('dashboard.employer');
    })->name('employer.dashboard');

    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin');
    })->name('admin.dashboard');

    // Application routes
    Route::get('/my-applications', [ApplicationController::class, 'myApplications'])->name('applications.my');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');

    // Employer routes
    Route::middleware(['role:employer'])->group(function () {
        Route::get('/my-jobs', [JobController::class, 'myJobs'])->name('jobs.my');
        Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/jobs/{job}/applications', [ApplicationController::class, 'jobApplications'])->name('applications.job');
        Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');

        // Profile update route
        Route::put('/employer/profile', [UserController::class, 'updateProfile'])->name('employer.profile.update');
    });

    // Admin routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/jobs/pending', [JobController::class, 'pendingJobs'])->name('admin.jobs.pending');
        Route::patch('/admin/jobs/{job}/approve', [JobController::class, 'approve'])->name('admin.jobs.approve');
        Route::patch('/admin/jobs/{job}/reject', [JobController::class, 'reject'])->name('admin.jobs.reject');
    });
});
