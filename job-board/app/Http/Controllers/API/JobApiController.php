<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class JobApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Job::with('employer')->approved()->active();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'LIKE', "%{$request->location}%");
        }

        // Filter by work type
        if ($request->filled('work_type')) {
            $query->where('work_type', $request->work_type);
        }

        // Filter by experience level
        if ($request->filled('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        $jobs = $query->latest()->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'location' => 'required|string|max:255',
            'work_type' => ['required', Rule::in(['remote', 'on-site', 'hybrid'])],
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'benefits' => 'nullable|string',
            'category' => 'required|string|max:255',
            'experience_level' => ['required', Rule::in(['entry', 'mid', 'senior', 'lead'])],
            'application_deadline' => 'required|date|after:today',
        ]);

        $validated['employer_id'] = Auth::id();

        $job = Job::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Job posted successfully! It will be reviewed by admin.',
            'data' => $job->load('employer')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        $user = Auth::user();
        if (!$job->isActive() && !($job->employer_id === Auth::id() || ($user && $user->role === 'admin'))) {
            return response()->json([
                'success' => false,
                'message' => 'Job not found'
            ], 404);
        }

        $job->load('employer');

        return response()->json([
            'success' => true,
            'data' => $job
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job)
    {
        if ($job->employer_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'responsibilities' => 'required|string',
            'location' => 'required|string|max:255',
            'work_type' => ['required', Rule::in(['remote', 'on-site', 'hybrid'])],
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'benefits' => 'nullable|string',
            'category' => 'required|string|max:255',
            'experience_level' => ['required', Rule::in(['entry', 'mid', 'senior', 'lead'])],
            'application_deadline' => 'required|date|after:today',
        ]);

        $job->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Job updated successfully!',
            'data' => $job->load('employer')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        if ($job->employer_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $job->delete();

        return response()->json([
            'success' => true,
            'message' => 'Job deleted successfully!'
        ]);
    }

    /**
     * Get employer's jobs
     */
    public function myJobs()
    {
        $jobs = Job::where('employer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }

    /**
     * Search jobs
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Get jobs by category
     */
    public function byCategory($category)
    {
        $jobs = Job::with('employer')
            ->approved()
            ->active()
            ->where('category', $category)
            ->latest()
            ->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }

    /**
     * Get pending jobs for admin
     */
    public function pendingJobs()
    {
        $jobs = Job::with('employer')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }

    /**
     * Approve job (Admin only)
     */
    public function approve(Job $job)
    {
        $job->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => 'Job approved successfully!'
        ]);
    }

    /**
     * Reject job (Admin only)
     */
    public function reject(Job $job)
    {
        $job->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'Job rejected successfully!'
        ]);
    }

    /**
     * Get admin statistics
     */
    public function stats()
    {
        $stats = [
            'total_jobs' => Job::count(),
            'active_jobs' => Job::approved()->active()->count(),
            'pending_jobs' => Job::where('status', 'pending')->count(),
            'total_applications' => \App\Models\Application::count(),
            'recent_jobs' => Job::with('employer')->latest()->take(5)->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
