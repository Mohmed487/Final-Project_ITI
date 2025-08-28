@extends('layouts.app')

@section('title', 'Application Details')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-file-alt me-2"></i>Application Details</h4>
                </div>
                <div class="card-body">
                    <!-- Job Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary">Job Information</h5>
                            <p><strong>Title:</strong> {{ $application->job->title }}</p>
                            <p><strong>Company:</strong> {{ $application->job->employer->company_name ?? $application->job->employer->name }}</p>
                            <p><strong>Location:</strong> {{ $application->job->location }}</p>
                            <p><strong>Salary:</strong> ${{ number_format($application->job->salary_min) }} - ${{ number_format($application->job->salary_max) }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">Application Status</h5>
                            <p>
                                @switch($application->status)
                                @case('pending')
                                <span class="badge bg-warning fs-6">Pending Review</span>
                                @break
                                @case('accepted')
                                <span class="badge bg-success fs-6">Accepted</span>
                                @break
                                @case('rejected')
                                <span class="badge bg-danger fs-6">Rejected</span>
                                @break
                                @default
                                <span class="badge bg-secondary fs-6">{{ ucfirst($application->status) }}</span>
                                @endswitch
                            </p>
                            <p><strong>Applied Date:</strong> {{ $application->created_at->format('M d, Y h:i A') }}</p>
                            @if($application->updated_at != $application->created_at)
                            <p><strong>Last Updated:</strong> {{ $application->updated_at->format('M d, Y h:i A') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Candidate Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary">Candidate Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Name:</strong> {{ $application->candidate->name }}</p>
                                    <p><strong>Email:</strong> {{ $application->contact_email }}</p>
                                    @if($application->contact_phone)
                                    <p><strong>Phone:</strong> {{ $application->contact_phone }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    @if($application->resume_path)
                                    <p><strong>Resume:</strong>
                                        <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-download me-1"></i>Download Resume
                                        </a>
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cover Letter -->
                    @if($application->cover_letter)
                    <div class="mb-4">
                        <h5 class="text-primary">Cover Letter</h5>
                        <div class="border p-3 bg-light rounded">
                            {!! nl2br(e($application->cover_letter)) !!}
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="d-flex justify-content-between">
                        <div>
                            @can('update', $application)
                            @if($application->status === 'pending')
                            <form method="POST" action="{{ route('applications.accept', $application) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success me-2">
                                    <i class="fas fa-check me-1"></i>Accept Application
                                </button>
                            </form>
                            <form method="POST" action="{{ route('applications.reject', $application) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger me-2">
                                    <i class="fas fa-times me-1"></i>Reject Application
                                </button>
                            </form>
                            @endif
                            @endcan
                        </div>
                        <div>
                            <a href="{{ route('jobs.show', $application->job) }}" class="btn btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>View Job
                            </a>
                            @auth
                            @if(Auth::user()->role === 'candidate')
                            <a href="{{ route('applications.my') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to My Applications
                            </a>
                            @elseif(Auth::user()->role === 'employer')
                            <a href="{{ route('jobs.applications', $application->job) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Job Applications
                            </a>
                            @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection