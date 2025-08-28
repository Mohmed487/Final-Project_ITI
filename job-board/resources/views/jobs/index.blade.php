@extends('layouts.app')

@section('title', 'Browse Jobs')

@section('content')
<!-- Search Section -->
<section class="search-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="text-center mb-4">Find Your Dream Job</h1>
                <form id="job-search-form" method="GET" action="{{ route('jobs.index') }}" class="bg-white p-4 rounded shadow">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Job title, keywords..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="location" class="form-control" placeholder="Location" value="{{ request('location') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                <option value="technology" {{ request('category') === 'technology' ? 'selected' : '' }}>Technology</option>
                                <option value="marketing" {{ request('category') === 'marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="finance" {{ request('category') === 'finance' ? 'selected' : '' }}>Finance</option>
                                <option value="healthcare" {{ request('category') === 'healthcare' ? 'selected' : '' }}>Healthcare</option>
                                <option value="education" {{ request('category') === 'education' ? 'selected' : '' }}>Education</option>
                                <option value="sales" {{ request('category') === 'sales' ? 'selected' : '' }}>Sales</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>

                    <!-- Advanced Filters -->
                    <div class="row g-3 mt-2">
                        <div class="col-md-3">
                            <select name="work_type" class="form-select">
                                <option value="">Work Type</option>
                                <option value="remote" {{ request('work_type') === 'remote' ? 'selected' : '' }}>Remote</option>
                                <option value="on-site" {{ request('work_type') === 'on-site' ? 'selected' : '' }}>On-site</option>
                                <option value="hybrid" {{ request('work_type') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="experience_level" class="form-select">
                                <option value="">Experience Level</option>
                                <option value="entry" {{ request('experience_level') === 'entry' ? 'selected' : '' }}>Entry Level</option>
                                <option value="mid" {{ request('experience_level') === 'mid' ? 'selected' : '' }}>Mid Level</option>
                                <option value="senior" {{ request('experience_level') === 'senior' ? 'selected' : '' }}>Senior Level</option>
                                <option value="lead" {{ request('experience_level') === 'lead' ? 'selected' : '' }}>Lead</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            @if(request()->hasAny(['search', 'location', 'category', 'work_type', 'experience_level']))
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">Clear Filters</a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Jobs Listing -->
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    @if(request()->hasAny(['search', 'location', 'category', 'work_type', 'experience_level']))
                    Search Results ({{ $jobs->total() }} jobs found)
                    @else
                    Latest Jobs ({{ $jobs->total() }} jobs available)
                    @endif
                </h2>

                @auth
                @if(auth()->user()->role === 'employer')
                <a href="{{ route('jobs.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Post New Job
                </a>
                @endif
                @endauth
            </div>

            @if($jobs->count() > 0)
            <div class="row">
                @foreach($jobs as $job)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card job-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-secondary category-badge">{{ ucfirst($job->category) }}</span>
                                <small class="text-muted">{{ $job->created_at->diffForHumans() }}</small>
                            </div>

                            <h5 class="card-title">
                                <a href="{{ route('jobs.show', $job) }}" class="text-decoration-none" onclick="openInNewTab(event, this)">
                                    {{ $job->title }}
                                    <small class="text-muted ms-1"><i class="fas fa-external-link-alt"></i></small>
                                </a>
                            </h5>

                            <h6 class="text-muted mb-2">
                                <i class="fas fa-building"></i> {{ $job->employer->company_name ?? $job->employer->name }}
                            </h6>

                            <p class="card-text text-muted">
                                {{ Str::limit($job->description, 100) }}
                            </p>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i> {{ $job->location }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-laptop"></i> {{ ucfirst($job->work_type) }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-user-tie"></i> {{ ucfirst($job->experience_level) }}
                                    </small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> {{ $job->application_deadline->format('M d, Y') }}
                                    </small>
                                </div>
                            </div>

                            @if($job->salary_min || $job->salary_max)
                            <div class="mb-3">
                                <span class="badge salary-badge">{{ $job->formatted_salary }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary" onclick="openInNewTab(event, this)">
                                    <i class="fas fa-eye me-1"></i>View Details
                                    <small class="ms-1"><i class="fas fa-external-link-alt"></i></small>
                                </a>

                                @auth
                                @if(auth()->user()->role === 'candidate')
                                @php
                                $hasApplied = $job->applications()->where('candidate_id', auth()->id())->exists();
                                @endphp

                                @if($hasApplied)
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Applied</span>
                                @else
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-success btn-sm" onclick="openInNewTab(event, this)">
                                    <i class="fas fa-paper-plane me-1"></i>Apply Now
                                    <small class="ms-1"><i class="fas fa-external-link-alt"></i></small>
                                </a>
                                @endif
                                @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $jobs->withQueryString()->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4>No jobs found</h4>
                <p class="text-muted">Try adjusting your search criteria or check back later for new opportunities.</p>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary">Browse All Jobs</a>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Navigation functions for this page
    function openInNewTab(event, element) {
        event.preventDefault();
        const url = element.getAttribute('href');
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    // Add visual feedback for external links
    document.addEventListener('DOMContentLoaded', function() {
        const externalLinks = document.querySelectorAll('a[onclick*="openInNewTab"]');
        externalLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 5px 15px rgba(0, 102, 255, 0.3)';
            });

            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });

        // Show notification about navigation options
        if (!sessionStorage.getItem('jobNavigationTipsShown')) {
            setTimeout(() => {
                showBriefNotification('💡 جميع روابط الوظائف ستفتح في نوافذ جديدة للحفاظ على قائمة البحث!');
                sessionStorage.setItem('jobNavigationTipsShown', 'true');
            }, 2000);
        }
    });

    function showBriefNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'alert alert-info alert-dismissible fade show position-fixed';
        notification.style.cssText = `
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
            box-shadow: 0 10px 30px rgba(0, 102, 255, 0.3);
            border: 2px solid var(--primary-blue);
            background: var(--secondary-black) !important;
            color: var(--white) !important;
            animation: slideInUp 0.5s ease;
        `;

        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Auto remove after 6 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOutDown 0.5s ease';
                setTimeout(() => notification.remove(), 500);
            }
        }, 6000);
    }

    // Add animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutDown {
            from {
                transform: translateY(0);
                opacity: 1;
            }
            to {
                transform: translateY(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
</script>
@endpush

@endsection