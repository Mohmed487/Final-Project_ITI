@extends('layouts.app')

@section('title', 'My Jobs')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i>My Job Postings</h4>
                    <a href="{{ route('jobs.create') }}" class="btn btn-light">
                        <i class="fas fa-plus me-2"></i>Post New Job
                    </a>
                </div>
                <div class="card-body">
                    @if($jobs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Applications</th>
                                    <th>Status</th>
                                    <th>Posted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jobs as $job)
                                <tr>
                                    <td>
                                        <strong>{{ $job->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $job->company_name }}</small>
                                    </td>
                                    <td>{{ $job->location }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst(str_replace('-', ' ', $job->type)) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('jobs.applications', $job) }}" class="btn btn-sm btn-outline-primary">
                                            {{ $job->applications->count() }} Applications
                                        </a>
                                    </td>
                                    <td>
                                        @switch($job->status)
                                        @case('pending')
                                        <span class="badge bg-warning">Pending</span>
                                        @break
                                        @case('approved')
                                        <span class="badge bg-success">Approved</span>
                                        @break
                                        @case('rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                        @break
                                        @case('closed')
                                        <span class="badge bg-secondary">Closed</span>
                                        @break
                                        @default
                                        <span class="badge bg-secondary">{{ ucfirst($job->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($job->status !== 'closed')
                                            <a href="{{ route('jobs.edit', $job) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $job->id }}">
                                                <i class="fas fa-trash"></i>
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
                        {{ $jobs->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Jobs Posted Yet</h5>
                        <p class="text-muted">Start building your team by posting your first job.</p>
                        <a href="{{ route('jobs.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Post Your First Job
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modals -->
@foreach($jobs as $job)
<div class="modal fade" id="deleteModal{{ $job->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Job</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the job "<strong>{{ $job->title }}</strong>"?</p>
                <p class="text-warning"><small><i class="fas fa-exclamation-triangle me-1"></i>This action cannot be undone. All applications will also be deleted.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('jobs.destroy', $job) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete Job
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection