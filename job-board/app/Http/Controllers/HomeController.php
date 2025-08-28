<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     */
    public function index()
    {
        // Get some stats for the homepage
        $totalJobs = Job::approved()->active()->count();
        $totalJobSeekers = User::where('role', 'candidate')->count();
        $totalCompanies = User::where('role', 'employer')->count();

        // Get featured jobs
        $featuredJobs = Job::with('employer')
            ->approved()
            ->active()
            ->latest()
            ->limit(6)
            ->get();

        return view('home', compact('totalJobs', 'totalJobSeekers', 'totalCompanies', 'featuredJobs'));
    }
}
