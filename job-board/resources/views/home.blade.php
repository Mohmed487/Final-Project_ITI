@extends('layouts.app')

@section('title', 'Find Your Perfect Job - Job Board')

@section('content')
<!-- Hero Section -->
<section class="hero-section py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Find Your Perfect Job</h1>
                <p class="lead mb-4">Connect with top employers and discover opportunities that match your skills and aspirations.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('jobs.index') }}" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-search"></i> Browse Jobs
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-user-plus"></i> Get Started
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image">
                    <i class="fas fa-briefcase" style="font-size: 15rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Our Job Board?</h2>
            <p class="text-muted">We connect talented professionals with innovative companies</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="feature-card text-center p-4 h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-users text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h4>For Job Seekers</h4>
                    <p class="text-muted mb-4">Search and apply for jobs from top companies. Create your profile and let employers find you.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="fas fa-check text-success"></i> Advanced job search filters</li>
                        <li><i class="fas fa-check text-success"></i> Easy application process</li>
                        <li><i class="fas fa-check text-success"></i> Application tracking</li>
                        <li><i class="fas fa-check text-success"></i> Email notifications</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="feature-card text-center p-4 h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-building text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4>For Employers</h4>
                    <p class="text-muted mb-4">Post jobs and find the perfect candidates for your company. Manage applications efficiently.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="fas fa-check text-success"></i> Easy job posting</li>
                        <li><i class="fas fa-check text-success"></i> Candidate management</li>
                        <li><i class="fas fa-check text-success"></i> Application tracking</li>
                        <li><i class="fas fa-check text-success"></i> Company branding</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="feature-card text-center p-4 h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt text-info" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Secure & Reliable</h4>
                    <p class="text-muted mb-4">Your data is safe with us. We ensure privacy and security for all users.</p>
                    <ul class="list-unstyled text-start">
                        <li><i class="fas fa-check text-success"></i> Data encryption</li>
                        <li><i class="fas fa-check text-success"></i> Privacy protection</li>
                        <li><i class="fas fa-check text-success"></i> Verified companies</li>
                        <li><i class="fas fa-check text-success"></i> 24/7 support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Popular Job Categories</h2>
            <p class="text-muted">Explore opportunities in various industries</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="category-card bg-white p-4 rounded shadow-sm text-center h-100">
                    <div class="category-icon mb-3">
                        <i class="fas fa-laptop-code text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Technology</h5>
                    <p class="text-muted">150+ jobs available</p>
                    <a href="{{ route('jobs.index', ['category' => 'technology']) }}" class="btn btn-outline-primary">Explore Jobs</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="category-card bg-white p-4 rounded shadow-sm text-center h-100">
                    <div class="category-icon mb-3">
                        <i class="fas fa-chart-line text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Marketing</h5>
                    <p class="text-muted">80+ jobs available</p>
                    <a href="{{ route('jobs.index', ['category' => 'marketing']) }}" class="btn btn-outline-success">Explore Jobs</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="category-card bg-white p-4 rounded shadow-sm text-center h-100">
                    <div class="category-icon mb-3">
                        <i class="fas fa-dollar-sign text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Finance</h5>
                    <p class="text-muted">120+ jobs available</p>
                    <a href="{{ route('jobs.index', ['category' => 'finance']) }}" class="btn btn-outline-warning">Explore Jobs</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="category-card bg-white p-4 rounded shadow-sm text-center h-100">
                    <div class="category-icon mb-3">
                        <i class="fas fa-heartbeat text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Healthcare</h5>
                    <p class="text-muted">90+ jobs available</p>
                    <a href="{{ route('jobs.index', ['category' => 'healthcare']) }}" class="btn btn-outline-danger">Explore Jobs</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="category-card bg-white p-4 rounded shadow-sm text-center h-100">
                    <div class="category-icon mb-3">
                        <i class="fas fa-graduation-cap text-info" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Education</h5>
                    <p class="text-muted">60+ jobs available</p>
                    <a href="{{ route('jobs.index', ['category' => 'education']) }}" class="btn btn-outline-info">Explore Jobs</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="category-card bg-white p-4 rounded shadow-sm text-center h-100">
                    <div class="category-icon mb-3">
                        <i class="fas fa-handshake text-secondary" style="font-size: 3rem;"></i>
                    </div>
                    <h5>Sales</h5>
                    <p class="text-muted">70+ jobs available</p>
                    <a href="{{ route('jobs.index', ['category' => 'sales']) }}" class="btn btn-outline-secondary">Explore Jobs</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 fw-bold">{{ $totalJobs }}+</h2>
                    <p class="h5">Active Jobs</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 fw-bold">{{ $totalJobSeekers }}+</h2>
                    <p class="h5">Job Seekers</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 fw-bold">{{ $totalCompanies }}+</h2>
                    <p class="h5">Companies</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 fw-bold">95%</h2>
                    <p class="h5">Success Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Jobs Section -->
@if($featuredJobs->count() > 0)
<section class="featured-jobs-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Latest Job Opportunities</h2>
            <p class="text-muted">Discover the newest job openings from top companies</p>
        </div>

        <div class="row g-4">
            @foreach($featuredJobs as $job)
            <div class="col-lg-4 col-md-6">
                <div class="job-card bg-white p-4 rounded shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="job-company">
                            <h6 class="text-primary mb-0">{{ $job->employer->name }}</h6>
                            <small class="text-muted">{{ $job->location }}</small>
                        </div>
                        <span class="badge bg-primary">{{ ucfirst($job->work_type) }}</span>
                    </div>

                    <h5 class="job-title mb-2">{{ $job->title }}</h5>
                    <p class="text-muted mb-3">{{ Str::limit($job->description, 100) }}</p>

                    <div class="job-meta mb-3">
                        <span class="badge bg-light text-dark me-2">{{ ucfirst($job->category) }}</span>
                        <span class="badge bg-light text-dark">{{ ucfirst($job->experience_level) }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-success fw-bold">${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}</span>
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary btn-sm">View Job</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-search"></i> View All Jobs
            </a>
        </div>
    </div>
</section>
@endif

<!-- Call to Action -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Ready to Get Started?</h2>
                <p class="lead mb-4">Join thousands of professionals who have found their dream jobs through our platform.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-user-plus"></i> Join as Job Seeker
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-building"></i> Post Jobs as Employer
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .min-vh-75 {
        min-height: 75vh;
    }

    .feature-card {
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        transition: transform 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .category-card {
        transition: transform 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .job-card {
        border: 1px solid #e9ecef;
        transition: transform 0.3s ease;
    }

    .job-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .job-title {
        color: #333;
        line-height: 1.3;
    }

    .hero-section {
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><polygon points="1000,100 1000,0 0,100"/></svg>');
        background-size: 100% 100%;
    }

    .hero-section .container {
        position: relative;
        z-index: 1;
    }
</style>
@endsection