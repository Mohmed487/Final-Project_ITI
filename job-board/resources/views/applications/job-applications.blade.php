@extends('layouts.app')

@section('title', 'Job Applications - ' . $job->title)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-users me-2"></i>Applications for: {{ $job->title }}</h4>
                    <small>{{ $job->company_name }} - {{ $job->location }}</small>
                </div>
                <div class="card-body">
                    @if($applications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th>Contact</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $application)
                                <tr>
                                    <td>
                                        <strong>{{ $application->candidate->name }}</strong>
                                        @if($application->cover_letter)
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-envelope"></i> Cover letter included
                                        </small>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <i class="fas fa-envelope"></i> {{ $application->contact_email }}
                                        </div>
                                        @if($application->contact_phone)
                                        <div>
                                            <i class="fas fa-phone"></i> {{ $application->contact_phone }}
                                        </div>
                                        @endif
                                    </td>
                                    <td>{{ $application->created_at->format('M d, Y h:i A') }}</td>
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
                                        <div class="btn-group" role="group">
                                            @if($application->resume_path)
                                            <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-download"></i> Resume
                                            </a>
                                            @endif

                                            @if($application->status === 'pending')
                                            <form method="POST" action="{{ route('applications.accept', $application) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i> Accept
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('applications.reject', $application) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                            @endif

                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#coverLetterModal{{ $application->id }}">
                                                <i class="fas fa-eye"></i> Details
                                            </button>
                                        </div>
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
                        <p class="text-muted">No candidates have applied for this job yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cover Letter Modals -->
@foreach($applications as $application)
<div class="modal fade" id="coverLetterModal{{ $application->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Application Details - {{ $application->candidate->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Candidate Information</h6>
                        <p><strong>Name:</strong> {{ $application->candidate->name }}</p>
                        <p><strong>Email:</strong> {{ $application->contact_email }}</p>
                        @if($application->contact_phone)
                        <p><strong>Phone:</strong> {{ $application->contact_phone }}</p>
                        @endif
                        <p><strong>Applied:</strong> {{ $application->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Application Status</h6>
                        <p>
                            @switch($application->status)
                            @case('pending')
                            <span class="badge bg-warning">Pending Review</span>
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
                        </p>
                    </div>
                </div>

                @if($application->cover_letter)
                <div class="mt-3">
                    <h6>Cover Letter</h6>
                    <div class="border p-3 bg-light">
                        {!! nl2br(e($application->cover_letter)) !!}
                    </div>
                </div>
                @else
                <div class="mt-3">
                    <p class="text-muted"><em>No cover letter provided</em></p>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                @if($application->resume_path)
                <a href="{{ Storage::url($application->resume_path) }}" target="_blank" class="btn btn-info">
                    <i class="fas fa-download me-2"></i>Download Resume
                </a>
                @endif
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection