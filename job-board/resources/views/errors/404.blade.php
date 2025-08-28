@extends('layouts.app')

@section('title', '404 - Page Not Found')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-lg-8 text-center">
            <div class="error-page fade-in-up">
                <h1 class="display-1 text-primary fw-bold glow-blue">404</h1>
                <h2 class="mb-4 fw-bold">Oops! Page Not Found</h2>
                <p class="lead mb-5">
                    The page you're looking for doesn't exist or requires authentication in our premium system.
                </p>

                @guest
                <div class="card border-warning mb-4">
                    <div class="card-body bg-light">
                        <h5 class="card-title text-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>Authentication Required
                        </h5>
                        <p class="card-text">
                            This page may require you to be logged in with the correct role.
                            If you're trying to access employer features like creating jobs, you need to login as an employer.
                        </p>
                        <div class="row justify-content-center">
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('login') }}?demo=employer" class="btn btn-primary w-100">
                                    <i class="fas fa-briefcase me-2"></i>Login as Employer
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('login') }}?demo=candidate" class="btn btn-info w-100">
                                    <i class="fas fa-user me-2"></i>Login as Candidate
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('login') }}?demo=admin" class="btn btn-danger w-100">
                                    <i class="fas fa-shield-alt me-2"></i>Login as Admin
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endguest

                <div class="row justify-content-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('home') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-search me-2"></i>Browse Jobs
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('demo.accounts') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-info-circle me-2"></i>Demo Accounts
                        </a>
                    </div>
                    @auth
                    <div class="col-md-3 mb-3">
                        @if(auth()->user()->role === 'employer')
                        <a href="{{ route('jobs.create') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-plus me-2"></i>Create Job
                        </a>
                        @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger w-100">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        @else
                        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-user-circle me-2"></i>Dashboard
                        </a>
                        @endif
                    </div>
                    @endauth
                </div>

                <hr class="my-5">

                <div class="row text-start">
                    <div class="col-md-6">
                        <h6 class="text-primary">Common Issues:</h6>
                        <ul class="list-unstyled small">
                            <li><i class="fas fa-check text-success me-2"></i>URL might be incorrect</li>
                            <li><i class="fas fa-check text-success me-2"></i>Page requires authentication</li>
                            <li><i class="fas fa-check text-success me-2"></i>Wrong user role for the page</li>
                            <li><i class="fas fa-check text-success me-2"></i>Page might have been moved</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-info">Quick Links:</h6>
                        <ul class="list-unstyled small">
                            <li><a href="{{ route('jobs.index') }}" class="text-decoration-none"><i class="fas fa-arrow-right me-2"></i>All Jobs</a></li>
                            <li><a href="{{ route('login') }}" class="text-decoration-none"><i class="fas fa-arrow-right me-2"></i>Login Page</a></li>
                            <li><a href="{{ route('register') }}" class="text-decoration-none"><i class="fas fa-arrow-right me-2"></i>Register</a></li>
                            <li><a href="{{ route('demo.accounts') }}" class="text-decoration-none"><i class="fas fa-arrow-right me-2"></i>Demo Accounts</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .error-page {
        padding: 2rem 0;
    }

    .error-page h1 {
        font-size: 8rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .error-page h1 {
            font-size: 6rem;
        }
    }
</style>
@endsection