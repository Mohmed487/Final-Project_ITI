@extends('layouts.app')

@section('title', $job->title . ' - Job Details')

@section('content')
<!-- Back Navigation -->
<div class="container mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <i class="fas fa-home me-1"></i>Home
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('jobs.index') }}" class="text-decoration-none" onclick="goBackToJobs(event)">
                    <i class="fas fa-briefcase me-1"></i>Jobs
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $job->title }}</li>
        </ol>
    </nav>

    <!-- Quick Navigation Buttons -->
    <div class="mb-3">
        <button onclick="goBackToJobs()" class="btn btn-outline-primary btn-sm me-2">
            <i class="fas fa-arrow-left me-1"></i>Back to Jobs
        </button>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm me-2">
            <i class="fas fa-print me-1"></i>Print
        </button>
        <button onclick="shareJob()" class="btn btn-outline-info btn-sm">
            <i class="fas fa-share-alt me-1"></i>Share
        </button>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <!-- Job Details -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <span class="badge bg-secondary mb-2">{{ ucfirst($job->category) }}</span>
                            <h1 class="h2 mb-2">{{ $job->title }}</h1>
                            <h5 class="text-muted">
                                <i class="fas fa-building"></i> {{ $job->employer->company_name ?? $job->employer->name }}
                            </h5>
                        </div>
                        <div class="text-end">
                            @if($job->salary_min || $job->salary_max)
                            <div class="h4 text-success mb-2">{{ $job->formatted_salary }}</div>
                            @endif
                            <small class="text-muted">Posted {{ $job->created_at->diffForHumans() }}</small>
                        </div>
                    </div>

                    <!-- Job Meta Info -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-map-marker-alt text-primary mb-2"></i>
                                <div class="fw-bold">Location</div>
                                <div class="text-muted">{{ $job->location }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-laptop text-primary mb-2"></i>
                                <div class="fw-bold">Work Type</div>
                                <div class="text-muted">{{ ucfirst($job->work_type) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-user-tie text-primary mb-2"></i>
                                <div class="fw-bold">Experience</div>
                                <div class="text-muted">{{ ucfirst($job->experience_level) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 text-center">
                                <i class="fas fa-calendar text-primary mb-2"></i>
                                <div class="fw-bold">Deadline</div>
                                <div class="text-muted">{{ $job->application_deadline->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="mb-4">
                        <h4>Job Description</h4>
                        <div class="text-muted">{!! nl2br(e($job->description)) !!}</div>
                    </div>

                    <!-- Responsibilities -->
                    <div class="mb-4">
                        <h4>Responsibilities</h4>
                        <div class="text-muted">{!! nl2br(e($job->responsibilities)) !!}</div>
                    </div>

                    <!-- Requirements -->
                    <div class="mb-4">
                        <h4>Requirements</h4>
                        <div class="text-muted">{!! nl2br(e($job->requirements)) !!}</div>
                    </div>

                    <!-- Benefits -->
                    @if($job->benefits)
                    <div class="mb-4">
                        <h4>Benefits</h4>
                        <div class="text-muted">{!! nl2br(e($job->benefits)) !!}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Application Section -->
        <div class="col-lg-4">
            <div class="card shadow position-sticky" style="top: 2rem;">
                <div class="card-body">
                    <!-- Company Info -->
                    <div class="text-center mb-4">
                        @if($job->employer->company_logo)
                        <img src="{{ asset('storage/' . $job->employer->company_logo) }}" alt="Company Logo" class="rounded-circle mb-3" width="80" height="80">
                        @else
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-building text-white fa-2x"></i>
                        </div>
                        @endif
                        <h5>{{ $job->employer->company_name ?? $job->employer->name }}</h5>
                        @if($job->employer->bio)
                        <p class="text-muted small">{{ $job->employer->bio }}</p>
                        @endif
                    </div>

                    @auth
                    @if(auth()->user()->role === 'candidate')
                    @php
                    $application = $job->applications()->where('candidate_id', auth()->id())->first();
                    @endphp

                    @if($application)
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> You have already applied for this position
                        <div class="mt-2">
                            <small class="text-muted">
                                Applied on {{ $application->applied_at->format('M d, Y') }}
                            </small>
                            <br>
                            <small class="text-muted">
                                Status: <span class="badge bg-{{ $application->status === 'pending' ? 'warning' : ($application->status === 'accepted' ? 'success' : 'danger') }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </small>
                        </div>
                    </div>
                    @elseif(!$job->isActive())
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> This job is no longer accepting applications.
                    </div>
                    @else
                    <!-- Application Form -->
                    <form action="{{ route('applications.store', $job) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <h5 class="mb-3">Apply for this position</h5>

                        <div class="mb-3">
                            <label for="contact_email" class="form-label">Contact Email *</label>
                            <input type="email" class="form-control @error('contact_email') is-invalid @enderror"
                                id="contact_email" name="contact_email" value="{{ old('contact_email', auth()->user()->email) }}" required>
                            @error('contact_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="contact_phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control @error('contact_phone') is-invalid @enderror"
                                id="contact_phone" name="contact_phone" value="{{ old('contact_phone', auth()->user()->phone) }}">
                            @error('contact_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="resume" class="form-label">Resume (PDF, DOC, DOCX) *</label>
                            <input type="file" class="form-control @error('resume') is-invalid @enderror"
                                id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                            @error('resume')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="cover_letter" class="form-label">Cover Letter</label>
                            <textarea class="form-control @error('cover_letter') is-invalid @enderror"
                                id="cover_letter" name="cover_letter" rows="4"
                                placeholder="Tell us why you're perfect for this role...">{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                    </form>
                    @endif
                    @elseif(auth()->user()->role === 'employer' && $job->employer_id === auth()->id())
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> This is your job posting
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('jobs.edit', $job) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Job
                        </a>
                        <a href="{{ route('applications.job', $job) }}" class="btn btn-primary">
                            <i class="fas fa-users"></i> View Applications
                        </a>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> You need to be a candidate to apply for this job.
                    </div>
                    @endif
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Please <a href="{{ route('login') }}">login</a> or <a href="{{ route('register') }}">register</a> to apply for this job.
                    </div>
                    @endauth

                    <!-- Share Options -->
                    <div class="mt-4 pt-3 border-top">
                        <h6>Share this job</h6>
                        <div class="d-flex gap-2">
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($job->title . ' at ' . ($job->employer->company_name ?? $job->employer->name)) }}&url={{ urlencode(request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard('{{ request()->url() }}')">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Jobs -->
    @if($relatedJobs = \App\Models\Job::approved()->active()->where('category', $job->category)->where('id', '!=', $job->id)->take(3)->get())
    @if($relatedJobs->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h4>Related Jobs</h4>
            <div class="row">
                @foreach($relatedJobs as $relatedJob)
                <div class="col-md-4 mb-4">
                    <div class="card job-card h-100">
                        <div class="card-body">
                            <h6 class="card-title">
                                <a href="{{ route('jobs.show', $relatedJob) }}" class="text-decoration-none">
                                    {{ $relatedJob->title }}
                                </a>
                            </h6>
                            <p class="text-muted small">{{ $relatedJob->employer->company_name ?? $relatedJob->employer->name }}</p>
                            <div class="small text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $relatedJob->location }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    @endif
</div>

@push('scripts')
<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            showNotification('✅ تم نسخ رابط الوظيفة!', 'success', 3000);
        });
    }

    function goBackToJobs(event) {
        if (event) event.preventDefault();

        // Check if user came from jobs page
        if (document.referrer.includes('/jobs') && !document.referrer.includes('/jobs/')) {
            window.history.back();
        } else {
            // Open jobs page in same tab
            window.location.href = '{{ route("jobs.index") }}';
        }
    }

    function shareJob() {
        const jobTitle = '{{ $job->title }}';
        const jobUrl = window.location.href;
        const companyName = '{{ $job->employer->company_name ?? $job->employer->name }}';

        if (navigator.share) {
            navigator.share({
                title: jobTitle + ' - ' + companyName,
                text: 'Check out this job opportunity!',
                url: jobUrl
            });
        } else {
            // Fallback to copying URL
            copyToClipboard(jobUrl);
        }
    }

    function showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0, 102, 255, 0.3);
            border: 2px solid var(--primary-blue);
            background: var(--secondary-black) !important;
            color: var(--white) !important;
            animation: slideInRight 0.5s ease;
        `;

        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, duration);
    }

    // Add print styles
    const printStyles = document.createElement('style');
    printStyles.textContent = `
        @media print {
            .navbar, .breadcrumb, .btn, .alert { display: none !important; }
            .container { max-width: 100% !important; }
            body { background: white !important; color: black !important; }
            .card { border: 1px solid #ddd !important; box-shadow: none !important; }
        }
    `;
    document.head.appendChild(printStyles);

    // Show helpful tip on load
    document.addEventListener('DOMContentLoaded', function() {
        if (!sessionStorage.getItem('jobDetailsTipsShown')) {
            setTimeout(() => {
                showNotification('💡 استخدم زر "العودة للوظائف" للرجوع بسهولة، أو اطبع الصفحة للحفظ!', 'info', 6000);
                sessionStorage.setItem('jobDetailsTipsShown', 'true');
            }, 2000);
        }
    });
</script>
@endpush
@endsection