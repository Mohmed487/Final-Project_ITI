@extends('layouts.app')

@section('title', 'Demo Accounts - Job Board')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5 fade-in-up">
                <h2 class="display-5 mb-3">🎯 <span class="text-primary">Premium</span> Demo Accounts</h2>
                <p class="lead">Experience the full power of our advanced Job Board system with these pre-configured accounts</p>
            </div>

            <!-- Account Types Cards -->
            <div class="row g-4 mb-5">
                <!-- Employer Account -->
                <div class="col-md-4">
                    <div class="card account-card h-100 border-primary">
                        <div class="card-header bg-primary text-white text-center">
                            <h5 class="mb-0">👨‍💼 Employer Account</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Email:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="employer@techsolutions.com" readonly>
                                    <button class="btn btn-outline-secondary btn-sm copy-btn" onclick="copyToClipboard('employer@techsolutions.com', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Password:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="password123" readonly>
                                    <button class="btn btn-outline-secondary btn-sm copy-btn" onclick="copyToClipboard('password123', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <h6 class="text-success">✅ Available Features:</h6>
                            <ul class="list-unstyled small features-list">
                                <li><i class="fas fa-check text-success me-2"></i>Create new job postings</li>
                                <li><i class="fas fa-check text-success me-2"></i>Manage existing jobs</li>
                                <li><i class="fas fa-check text-success me-2"></i>View job applications</li>
                                <li><i class="fas fa-check text-success me-2"></i>Accept/Reject candidates</li>
                                <li><i class="fas fa-check text-success me-2"></i>Employer dashboard</li>
                            </ul>
                            <div class="mt-3">
                                <a href="{{ route('login') }}?demo=employer" class="btn btn-gradient-primary w-100 mb-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login as Employer
                                </a>
                                <small class="text-muted d-block text-center">
                                    <i class="fas fa-info-circle me-1"></i>Auto-fills login form
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Candidate Account -->
                <div class="col-md-4">
                    <div class="card account-card h-100 border-info">
                        <div class="card-header bg-info text-white text-center">
                            <h5 class="mb-0">👤 Candidate Account</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Email:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="john.doe@email.com" readonly>
                                    <button class="btn btn-outline-secondary btn-sm copy-btn" onclick="copyToClipboard('john.doe@email.com', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Password:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="password123" readonly>
                                    <button class="btn btn-outline-secondary btn-sm copy-btn" onclick="copyToClipboard('password123', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <h6 class="text-success">✅ Available Features:</h6>
                            <ul class="list-unstyled small features-list">
                                <li><i class="fas fa-check text-success me-2"></i>Browse job listings</li>
                                <li><i class="fas fa-check text-success me-2"></i>Apply for jobs</li>
                                <li><i class="fas fa-check text-success me-2"></i>Track applications</li>
                                <li><i class="fas fa-check text-success me-2"></i>Update profile</li>
                                <li><i class="fas fa-check text-success me-2"></i>Candidate dashboard</li>
                            </ul>
                            <div class="mt-3">
                                <a href="{{ route('login') }}?demo=candidate" class="btn btn-info w-100 mb-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login as Candidate
                                </a>
                                <small class="text-muted d-block text-center">
                                    <i class="fas fa-info-circle me-1"></i>Auto-fills login form
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Account -->
                <div class="col-md-4">
                    <div class="card account-card h-100 border-danger">
                        <div class="card-header bg-danger text-white text-center">
                            <h5 class="mb-0">⚡ Admin Account</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Email:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="admin@jobboard.com" readonly>
                                    <button class="btn btn-outline-secondary btn-sm copy-btn" onclick="copyToClipboard('admin@jobboard.com', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Password:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="password123" readonly>
                                    <button class="btn btn-outline-secondary btn-sm copy-btn" onclick="copyToClipboard('password123', this)">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <h6 class="text-success">✅ Available Features:</h6>
                            <ul class="list-unstyled small features-list">
                                <li><i class="fas fa-check text-success me-2"></i>Manage all users</li>
                                <li><i class="fas fa-check text-success me-2"></i>Review pending jobs</li>
                                <li><i class="fas fa-check text-success me-2"></i>System analytics</li>
                                <li><i class="fas fa-check text-success me-2"></i>Full access control</li>
                                <li><i class="fas fa-check text-success me-2"></i>Admin dashboard</li>
                            </ul>
                            <div class="mt-3">
                                <a href="{{ route('login') }}?demo=admin" class="btn btn-danger w-100 mb-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login as Admin
                                </a>
                                <small class="text-muted d-block text-center">
                                    <i class="fas fa-info-circle me-1"></i>Auto-fills login form
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title text-center mb-4">🚀 Quick Access Links</h5>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-search me-2"></i>Browse All Jobs
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('login') }}" class="btn btn-outline-success w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login Page
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('register') }}" class="btn btn-outline-info w-100">
                                        <i class="fas fa-user-plus me-2"></i>Register New Account
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-home me-2"></i>Home Page
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructions Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">📋 How to Test the System</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary">For Employers:</h6>
                                    <ol class="small">
                                        <li>Login with employer account</li>
                                        <li>Go to <code>/jobs/create</code> or click "Create Job"</li>
                                        <li>Fill out job details and submit</li>
                                        <li>Visit <code>/my-jobs</code> to manage your jobs</li>
                                        <li>Review applications from candidates</li>
                                    </ol>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-info">For Candidates:</h6>
                                    <ol class="small">
                                        <li>Login with candidate account</li>
                                        <li>Browse jobs at <code>/jobs</code></li>
                                        <li>Click on any job to view details</li>
                                        <li>Apply for jobs you're interested in</li>
                                        <li>Track your applications in dashboard</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text, button) {
        navigator.clipboard.writeText(text).then(function() {
            // Show success feedback
            const icon = button.querySelector('i');
            const originalClass = icon.className;

            // Change to success icon
            icon.className = 'fas fa-check text-success';
            button.classList.add('copy-success');

            // Show toast notification
            showToast(`Copied: ${text}`, 'success');

            // Reset after 2 seconds
            setTimeout(() => {
                icon.className = originalClass;
                button.classList.remove('copy-success');
            }, 2000);
        }).catch(function() {
            showToast('Failed to copy text', 'error');
        });
    }

    function showToast(message, type) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
        toast.style.position = 'fixed';
        toast.style.top = '20px';
        toast.style.right = '20px';
        toast.style.zIndex = '9999';
        toast.setAttribute('role', 'alert');

        toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check' : 'times'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;

        // Add to page
        document.body.appendChild(toast);

        // Initialize Bootstrap toast
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 3000);
    }

    // Auto-fill login form if coming from demo page
    document.addEventListener('DOMContentLoaded', function() {
        // Check if we're on login page and have demo account in URL
        const urlParams = new URLSearchParams(window.location.search);
        const demoAccount = urlParams.get('demo');

        if (demoAccount && document.querySelector('input[name="email"]')) {
            const emailInput = document.querySelector('input[name="email"]');
            const passwordInput = document.querySelector('input[name="password"]');

            switch (demoAccount) {
                case 'employer':
                    emailInput.value = 'employer@techsolutions.com';
                    passwordInput.value = 'password123';
                    break;
                case 'candidate':
                    emailInput.value = 'john.doe@email.com';
                    passwordInput.value = 'password123';
                    break;
                case 'admin':
                    emailInput.value = 'admin@jobboard.com';
                    passwordInput.value = 'password123';
                    break;
            }
        }
    });
</script>
@endsection