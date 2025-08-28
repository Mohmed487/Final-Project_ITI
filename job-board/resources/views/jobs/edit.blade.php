@extends('layouts.app')

@section('title', 'Edit Job - ' . $job->title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Job: {{ $job->title }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('jobs.update', $job) }}">
                        @csrf
                        @method('PUT')

                        <!-- Job Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Job Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                id="title" name="title" value="{{ old('title', $job->title) }}" required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Company Name -->
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror"
                                id="company_name" name="company_name" value="{{ old('company_name', $job->company_name) }}" required>
                            @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="mb-3">
                            <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                id="location" name="location" value="{{ old('location', $job->location) }}"
                                placeholder="e.g., Cairo, Egypt" required>
                            @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label">Job Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                <option value="">Select a category</option>
                                <option value="technology" {{ old('category', $job->category) == 'technology' ? 'selected' : '' }}>Technology</option>
                                <option value="healthcare" {{ old('category', $job->category) == 'healthcare' ? 'selected' : '' }}>Healthcare</option>
                                <option value="finance" {{ old('category', $job->category) == 'finance' ? 'selected' : '' }}>Finance</option>
                                <option value="education" {{ old('category', $job->category) == 'education' ? 'selected' : '' }}>Education</option>
                                <option value="marketing" {{ old('category', $job->category) == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="sales" {{ old('category', $job->category) == 'sales' ? 'selected' : '' }}>Sales</option>
                                <option value="engineering" {{ old('category', $job->category) == 'engineering' ? 'selected' : '' }}>Engineering</option>
                                <option value="design" {{ old('category', $job->category) == 'design' ? 'selected' : '' }}>Design</option>
                                <option value="other" {{ old('category', $job->category) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Job Type -->
                        <div class="mb-3">
                            <label for="type" class="form-label">Job Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="">Select job type</option>
                                <option value="full-time" {{ old('type', $job->type) == 'full-time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part-time" {{ old('type', $job->type) == 'part-time' ? 'selected' : '' }}>Part Time</option>
                                <option value="contract" {{ old('type', $job->type) == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ old('type', $job->type) == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                <option value="internship" {{ old('type', $job->type) == 'internship' ? 'selected' : '' }}>Internship</option>
                            </select>
                            @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Salary Range -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="salary_min" class="form-label">Minimum Salary <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control @error('salary_min') is-invalid @enderror"
                                        id="salary_min" name="salary_min" value="{{ old('salary_min', $job->salary_min) }}"
                                        min="0" step="100" required>
                                    @error('salary_min')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="salary_max" class="form-label">Maximum Salary <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control @error('salary_max') is-invalid @enderror"
                                        id="salary_max" name="salary_max" value="{{ old('salary_max', $job->salary_max) }}"
                                        min="0" step="100" required>
                                    @error('salary_max')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Job Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="description" name="description" rows="6" required>{{ old('description', $job->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Requirements -->
                        <div class="mb-3">
                            <label for="requirements" class="form-label">Requirements</label>
                            <textarea class="form-control @error('requirements') is-invalid @enderror"
                                id="requirements" name="requirements" rows="4"
                                placeholder="List the key requirements for this position">{{ old('requirements', $job->requirements) }}</textarea>
                            @error('requirements')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Benefits -->
                        <div class="mb-3">
                            <label for="benefits" class="form-label">Benefits</label>
                            <textarea class="form-control @error('benefits') is-invalid @enderror"
                                id="benefits" name="benefits" rows="3"
                                placeholder="List the benefits offered with this position">{{ old('benefits', $job->benefits) }}</textarea>
                            @error('benefits')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Application Deadline -->
                        <div class="mb-3">
                            <label for="application_deadline" class="form-label">Application Deadline</label>
                            <input type="date" class="form-control @error('application_deadline') is-invalid @enderror"
                                id="application_deadline" name="application_deadline"
                                value="{{ old('application_deadline', $job->application_deadline ? $job->application_deadline->format('Y-m-d') : '') }}"
                                min="{{ date('Y-m-d') }}">
                            @error('application_deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status (if admin) -->
                        @if(Auth::user()->role === 'admin')
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="pending" {{ old('status', $job->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $job->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $job->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="closed" {{ old('status', $job->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i>Update Job
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validate salary range
        const salaryMin = document.getElementById('salary_min');
        const salaryMax = document.getElementById('salary_max');

        function validateSalaryRange() {
            const minVal = parseInt(salaryMin.value) || 0;
            const maxVal = parseInt(salaryMax.value) || 0;

            if (minVal > 0 && maxVal > 0 && minVal >= maxVal) {
                salaryMax.setCustomValidity('Maximum salary must be greater than minimum salary');
            } else {
                salaryMax.setCustomValidity('');
            }
        }

        salaryMin.addEventListener('input', validateSalaryRange);
        salaryMax.addEventListener('input', validateSalaryRange);
    });
</script>
@endsection