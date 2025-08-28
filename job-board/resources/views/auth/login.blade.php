@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow mt-5">
                <div class="card-body p-5">
                    <div class="text-center mb-4 fade-in-up">
                        <i class="fas fa-briefcase fa-3x text-primary mb-3 pulse-blue"></i>
                        <h2 class="fw-bold">Welcome Back!</h2>
                        <p class="text-light">Sign in to access your premium account</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility()">
                                    <i class="fas fa-eye" id="passwordToggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Sign In
                            </button>
                        </div>

                        <div class="text-center mt-3">
                            <p class="mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none">Sign up here</a></p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Access Cards -->
            <div class="row mt-4">
                <div class="col-6">
                    <div class="card text-center">
                        <div class="card-body py-3">
                            <i class="fas fa-user-tie text-primary mb-2"></i>
                            <h6 class="card-title mb-1">For Employers</h6>
                            <small class="text-muted">Post jobs and find talent</small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card text-center">
                        <div class="card-body py-3">
                            <i class="fas fa-search text-success mb-2"></i>
                            <h6 class="card-title mb-1">For Job Seekers</h6>
                            <small class="text-muted">Find your dream job</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('passwordToggleIcon');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Auto-fill demo accounts
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const demoAccount = urlParams.get('demo');

        if (demoAccount) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            // Show demo account info
            showDemoInfo(demoAccount);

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

    function showDemoInfo(accountType) {
        const infoDiv = document.createElement('div');
        infoDiv.className = 'alert alert-info alert-dismissible fade show';
        infoDiv.innerHTML = `
            <i class="fas fa-info-circle me-2"></i>
            <strong>Demo Account Selected:</strong> ${accountType.charAt(0).toUpperCase() + accountType.slice(1)} account credentials have been auto-filled.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        const form = document.querySelector('form');
        form.parentNode.insertBefore(infoDiv, form);
    }
</script>
@endpush
@endsection