@extends('layouts.app')

@section('title', 'Pending Jobs - Admin')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Jobs Pending Approval</h4>
                    <small>Review and approve job postings before they go live</small>
                </div>
                <div class="card-body">
                    @if($jobs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Details</th>
                                    <th>Company</th>
                                    <th>Salary Range</th>
                                    <th>Posted Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jobs as $job)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $job->title }}</strong>
                                            <span class="badge bg-secondary ms-2">{{ ucfirst($job->category) }}</span>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt me-1"></i>{{ $job->location }}
                                            <span class="ms-2">
                                                <i class="fas fa-clock me-1"></i>{{ ucfirst(str_replace('-', ' ', $job->type)) }}
                                            </span>
                                        </small>
                                    </td>
                                    <td>
                                        <div>{{ $job->company_name }}</div>
                                        <small class="text-muted">by {{ $job->employer->name }}</small>
                                    </td>
                                    <td>
                                        <strong>${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}</strong>
                                    </td>
                                    <td>{{ $job->created_at->format('M d, Y h:i A') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-info"
                                                data-bs-toggle="modal" data-bs-target="#viewModal{{ $job->id }}">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <form method="POST" action="{{ route('admin.jobs.approve', $job) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.jobs.reject', $job) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $jobs->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="text-muted">No Pending Jobs</h5>
                        <p class="text-muted">All job postings have been reviewed.</p>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Job Modals -->
@foreach($jobs as $job)
<div class="modal fade" id="viewModal{{ $job->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $job->title }} - {{ $job->company_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Job Information</h6>
                        <p><strong>Company:</strong> {{ $job->company_name }}</p>
                        <p><strong>Location:</strong> {{ $job->location }}</p>
                        <p><strong>Type:</strong> {{ ucfirst(str_replace('-', ' ', $job->type)) }}</p>
                        <p><strong>Category:</strong> {{ ucfirst($job->category) }}</p>
                        <p><strong>Salary:</strong> ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Employer Information</h6>
                        <p><strong>Employer:</strong> {{ $job->employer->name }}</p>
                        <p><strong>Email:</strong> {{ $job->employer->email }}</p>
                        <p><strong>Posted:</strong> {{ $job->created_at->format('M d, Y h:i A') }}</p>
                        @if($job->application_deadline)
                        <p><strong>Application Deadline:</strong> {{ $job->application_deadline->format('M d, Y') }}</p>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <h6>Job Description</h6>
                    <div class="border p-3 bg-light">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>

                @if($job->requirements)
                <div class="mb-3">
                    <h6>Requirements</h6>
                    <div class="border p-3 bg-light">
                        {!! nl2br(e($job->requirements)) !!}
                    </div>
                </div>
                @endif

                @if($job->benefits)
                <div class="mb-3">
                    <h6>Benefits</h6>
                    <div class="border p-3 bg-light">
                        {!! nl2br(e($job->benefits)) !!}
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form method="POST" action="{{ route('admin.jobs.approve', $job) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-1"></i>Approve Job
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.jobs.reject', $job) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-1"></i>Reject Job
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection