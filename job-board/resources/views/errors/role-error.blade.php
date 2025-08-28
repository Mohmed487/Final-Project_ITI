@extends('layouts.app')

@section('title', 'Access Denied')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-danger error-page">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-user-slash fa-5x text-danger"></i>
                    </div>

                    <h1 class="h2 text-danger mb-3">Access Denied</h1>
                    <p class="lead mb-4">You don't have permission to access this page.</p>

                    <div class="alert alert-warning">
                        <h5><i class="fas fa-info-circle me-2"></i>Role Information</h5>
                        <p class="mb-2"><strong>Your Current Role:</strong>
                            <span class="badge bg-secondary">{{ ucfirst($current_role) }}</span>
                        </p>
                        <p class="mb-0"><strong>Required Role:</strong>
                            <span class="badge bg-success">{{ ucfirst($required_role) }}</span>
                        </p>
                    </div>

                    <div class="alert alert-info">
                        <h5><i class="fas fa-lightbulb me-2"></i>What can you do?</h5>
                        <ul class="list-unstyled mb-0">
                            @if($current_role === 'candidate')
                            <li><i class="fas fa-check text-success me-2"></i>Browse and apply for jobs</li>
                            <li><i class="fas fa-check text-success me-2"></i>Manage your applications</li>
                            <li><i class="fas fa-check text-success me-2"></i>View your dashboard</li>
                            @elseif($current_role === 'admin')
                            <li><i class="fas fa-check text-success me-2"></i>Manage all jobs and users</li>
                            <li><i class="fas fa-check text-success me-2"></i>Approve/reject job postings</li>
                            <li><i class="fas fa-check text-success me-2"></i>Access admin dashboard</li>
                            @else
                            <li><i class="fas fa-question text-warning me-2"></i>Contact administrator for role assignment</li>
                            @endif
                        </ul>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        @if($current_role === 'candidate')
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Browse Jobs
                        </a>
                        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>My Dashboard
                        </a>
                        @elseif($current_role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                        </a>
                        <a href="{{ route('admin.jobs.pending') }}" class="btn btn-outline-primary">
                            <i class="fas fa-clock me-2"></i>Pending Jobs
                        </a>
                        @endif

                        <a href="{{ route('home') }}" class="btn btn-secondary">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                    </div>

                    @if($current_role !== 'employer')
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6><i class="fas fa-question-circle me-2"></i>Need to post jobs?</h6>
                        <p class="mb-2 small">If you need to post jobs, you need an Employer account.</p>

                        @if($current_role === 'candidate')
                        <a href="{{ route('fix.role') }}" class="btn btn-sm btn-success me-2">
                            <i class="fas fa-user-tie me-1"></i>Upgrade to Employer
                        </a>
                        @endif

                        <a href="{{ route('demo.accounts') }}" class="btn btn-sm btn-info">
                            <i class="fas fa-users me-1"></i>Try Demo Employer Account
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection