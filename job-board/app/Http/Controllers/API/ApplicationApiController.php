<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Job;
use App\Models\Application;

class ApplicationApiController extends Controller
{
    /**
     * Apply for a job
     */
    public function store(Request $request, Job $job)
    {
        // Check if job is active and approved
        if (!$job->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'This job is no longer available'
            ], 400);
        }

        // Check if user already applied
        $existingApplication = Application::where('user_id', Auth::id())
            ->where('job_id', $job->id)
            ->first();

        if ($existingApplication) {
            return response()->json([
                'success' => false,
                'message' => 'You have already applied for this job'
            ], 400);
        }

        // Check if user is trying to apply to their own job
        if ($job->employer_id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot apply to your own job'
            ], 400);
        }

        $validated = $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
        ]);

        $application = Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'status' => 'pending',
        ]);

        $application->load(['user', 'job']);

        return response()->json([
            'success' => true,
            'message' => 'Application submitted successfully!',
            'data' => $application
        ], 201);
    }

    /**
     * Get user's applications
     */
    public function myApplications()
    {
        $applications = Application::with(['job', 'job.employer'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    /**
     * Get applications for a specific job (Employer only)
     */
    public function jobApplications(Job $job)
    {
        // Check if user owns this job
        if ($job->employer_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $applications = Application::with('user')
            ->where('job_id', $job->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    /**
     * Update application status (Employer only)
     */
    public function updateStatus(Request $request, Application $application)
    {
        // Check if user owns the job
        if ($application->job->employer_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $application->update($validated);
        $application->load(['user', 'job']);

        return response()->json([
            'success' => true,
            'message' => 'Application status updated successfully!',
            'data' => $application
        ]);
    }

    /**
     * Get all applications (Admin only)
     */
    public function index()
    {
        $applications = Application::with(['user', 'job', 'job.employer'])
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    /**
     * Get specific application details
     */
    public function show(Application $application)
    {
        $user = Auth::user();
        // Check permissions
        if (
            $application->user_id !== Auth::id() &&
            $application->job->employer_id !== Auth::id() &&
            !($user && $user->role === 'admin')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $application->load(['user', 'job', 'job.employer']);

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }
}
