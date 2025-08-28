@extends('layouts.app')

@section('title', 'My Applications')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-file-alt me-2"></i>My Job Applications</h4>
                </div>
                <div class="card-body">
                    @if($applications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $application)
                                <tr>
                                    <td>
                                        <strong>{{ $application->job->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $application->job->location }}</small>
                                    </td>
                                    <td>{{ $application->job->employer->company_name ?? $application->job->employer->name }}</td>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @switch($application->status)
                                        @case('pending')
                                        <span class="badge bg-warning">Pending</span>
                                        @break
                                        @case('accepted')
                                        <span class="badge bg-success">Accepted</span>
                                        @break
                                        @case('rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                        @break
                                        @default
                                        <span class="badge bg-secondary">{{ ucfirst($application->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <a href="{{ route('jobs.show', $application->job) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View Job
                                        </a>
                                        @if($application->resume_path)
                                        <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-download"></i> Resume
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $applications->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Applications Yet</h5>
                        <p class="text-muted">You haven't applied for any jobs yet.</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Browse Jobs
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection