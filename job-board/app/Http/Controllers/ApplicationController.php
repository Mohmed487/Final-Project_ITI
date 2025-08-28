<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    /**
     * Store a newly created application.
     */
    public function store(Request $request, Job $job)
    {
        // Check if job is active and approved
        if (!$job->isActive()) {
            return back()->withErrors(['job' => 'This job is no longer accepting applications.']);
        }

        // Check if user already applied
        $existingApplication = Application::where('job_id', $job->id)
            ->where('candidate_id', Auth::id())
            ->first();

        if ($existingApplication) {
            return back()->withErrors(['application' => 'You have already applied for this job.']);
        }

        $validated = $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        // Store resume file
        $resumePath = $request->file('resume')->store('resumes', 'public');

        Application::create([
            'job_id' => $job->id,
            'candidate_id' => Auth::id(),
            'cover_letter' => $validated['cover_letter'],
            'resume_path' => $resumePath,
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
        ]);

        return back()->with('success', 'Application submitted successfully!');
    }

    /**
     * Show candidate's applications
     */
    public function myApplications()
    {
        $applications = Application::with(['job', 'job.employer'])
            ->where('candidate_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('applications.my-applications', compact('applications'));
    }

    /**
     * Show applications for a specific job (Employer)
     */
    public function jobApplications(Job $job)
    {
        if ($job->employer_id !== Auth::id()) {
            abort(403);
        }

        $applications = Application::with('candidate')
            ->where('job_id', $job->id)
            ->latest()
            ->paginate(10);

        return view('applications.job-applications', compact('applications', 'job'));
    }

    /**
     * Update application status (Employer)
     */
    public function updateStatus(Request $request, Application $application)
    {
        $job = $application->job;

        if ($job->employer_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'accepted', 'rejected'])],
        ]);

        $application->update($validated);

        return back()->with('success', 'Application status updated successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        $job = $application->job;

        // Check permissions
        $user = Auth::user();
        if (
            $application->candidate_id !== Auth::id() &&
            $job->employer_id !== Auth::id() &&
            !($user && $user->role === 'admin')
        ) {
            abort(403);
        }

        return view('applications.show', compact('application'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        if ($application->candidate_id !== Auth::id()) {
            abort(403);
        }

        // Delete resume file
        if ($application->resume_path) {
            Storage::disk('public')->delete($application->resume_path);
        }

        $application->delete();

        return back()->with('success', 'Application withdrawn successfully!');
    }
}
