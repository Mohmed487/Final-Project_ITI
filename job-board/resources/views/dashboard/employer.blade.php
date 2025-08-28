@extends('layouts.app')

@section('title', 'Employer Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Welcome Section -->
        <div class="col-12">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h1 class="h3 mb-0">Welcome back, {{ Auth::user()->name }}!</h1>
                            <p class="mb-0">{{ Auth::user()->company_name }} - Manage your job postings and applications</p>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex gap-2">
                                <a href="{{ route('jobs.create') }}" class="btn btn-light btn-sm" onclick="openInNewTab(event, this)">
                                    <i class="fas fa-plus me-1"></i>New Job
                                    <small><i class="fas fa-external-link-alt ms-1"></i></small>
                                </a>
                                <a href="{{ route('jobs.my') }}" class="btn btn-outline-light btn-sm" onclick="openInNewTab(event, this)">
                                    <i class="fas fa-briefcase me-1"></i>My Jobs
                                    <small><i class="fas fa-external-link-alt ms-1"></i></small>
                                </a>
                            </div>
                            <i class="fas fa-building fa-3x opacity-75 mt-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Stats -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-left-primary h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                My Job Posts
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->jobListings->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-briefcase fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-left-success h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Applications
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->jobListings->sum(function($job) { return $job->applications->count(); }) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-left-info h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Active Jobs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->jobListings->where('status', 'approved')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-left-warning h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Approval
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->jobListings->where('status', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('jobs.create') }}" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-2"></i>Post New Job
                        </a>
                        <a href="{{ route('jobs.my') }}" class="btn btn-outline-success">
                            <i class="fas fa-list me-2"></i>Manage My Jobs
                        </a>
                        <a href="#" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#companyModal">
                            <i class="fas fa-building me-2"></i>Update Company Info
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Jobs -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>Recent Job Posts</h5>
                </div>
                <div class="card-body">
                    @if(Auth::user()->jobListings->count() > 0)
                    @foreach(Auth::user()->jobListings->take(5) as $job)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h6 class="mb-1">{{ $job->title }}</h6>
                            <small class="text-muted">{{ $job->created_at->diffForHumans() }} • {{ $job->applications->count() }} applications</small>
                        </div>
                        <span class="badge bg-{{ $job->status == 'approved' ? 'success' : ($job->status == 'pending' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </div>
                    @endforeach
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No job posts yet. <a href="{{ route('jobs.create') }}">Create your first job!</a></p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    @if(Auth::user()->jobListings->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Recent Applications</h5>
                </div>
                <div class="card-body">
                    @php
                    $recentApplications = Auth::user()->jobListings
                    ->flatMap(function($job) { return $job->applications; })
                    ->sortByDesc('created_at')
                    ->take(5);
                    @endphp

                    @if($recentApplications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th>Job Title</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApplications as $application)
                                <tr>
                                    <td>{{ $application->candidate->name }}</td>
                                    <td>{{ $application->job->title }}</td>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $application->status == 'pending' ? 'warning' : ($application->status == 'accepted' ? 'success' : ($application->status == 'interview' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('applications.show', $application) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No applications yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Company Modal -->
<div class="modal fade" id="companyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Company Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="companyUpdateForm" method="POST" action="{{ route('employer.profile.update.temp') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="{{ Auth::user()->company_name }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ Auth::user()->phone }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control" value="{{ Auth::user()->website }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Company Description</label>
                            <textarea name="bio" class="form-control" rows="3">{{ Auth::user()->bio }}</textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ Auth::user()->location }}">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="document.getElementById('companyUpdateForm').submit()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left: 4px solid #007bff !important;
    }

    .border-left-success {
        border-left: 4px solid #28a745 !important;
    }

    .border-left-info {
        border-left: 4px solid #17a2b8 !important;
    }

    .border-left-warning {
        border-left: 4px solid #ffc107 !important;
    }
</style>

@push('scripts')
<script>
    function openInNewTab(event, element) {
        event.preventDefault();
        const url = element.getAttribute('href');
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    // Show navigation tip for dashboard
    document.addEventListener('DOMContentLoaded', function() {
        if (!sessionStorage.getItem('dashboardTipsShown')) {
            setTimeout(() => {
                showNotification('💡 نصيحة: جميع الروابط السريعة تفتح في نوافذ جديدة للحفاظ على لوحة التحكم مفتوحة!', 'info', 5000);
                sessionStorage.setItem('dashboardTipsShown', 'true');
            }, 3000);
        }
    });

    function showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0, 102, 255, 0.3);
            border: 2px solid var(--primary-blue);
            background: var(--secondary-black) !important;
            color: var(--white) !important;
            animation: slideInRight 0.5s ease;
        `;

        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, duration);
    }
</script>
@endpush

@endsection