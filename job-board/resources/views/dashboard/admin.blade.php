@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Welcome Section -->
        <div class="col-12">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h1 class="h3 mb-0">Admin Dashboard</h1>
                            <p class="mb-0">Welcome back, {{ Auth::user()->name }}! Manage the entire job board system</p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users-cog fa-3x opacity-75"></i>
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
                                Total Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\User::count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-primary"></i>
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
                                Total Job Posts
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Job::count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-briefcase fa-2x text-success"></i>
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
                                {{ \App\Models\Job::where('status', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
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
                                Total Applications
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Application::count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-info"></i>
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
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.jobs.pending') }}" class="btn btn-outline-warning">
                            <i class="fas fa-clock me-2"></i>Review Pending Jobs
                            @if(\App\Models\Job::where('status', 'pending')->count() > 0)
                            <span class="badge bg-warning text-dark ms-2">{{ \App\Models\Job::where('status', 'pending')->count() }}</span>
                            @endif
                        </a>
                        <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#usersModal">
                            <i class="fas fa-users me-2"></i>Manage Users
                        </a>
                        <a href="#" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#statsModal">
                            <i class="fas fa-chart-bar me-2"></i>View Statistics
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Distribution -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-pie-chart me-2"></i>User Distribution</h5>
                </div>
                <div class="card-body">
                    @php
                    $adminCount = \App\Models\User::where('role', 'admin')->count();
                    $employerCount = \App\Models\User::where('role', 'employer')->count();
                    $candidateCount = \App\Models\User::where('role', 'candidate')->count();
                    $totalUsers = \App\Models\User::count();

                    $adminPercentage = $totalUsers > 0 ? round(($adminCount / $totalUsers) * 100, 2) : 0;
                    $employerPercentage = $totalUsers > 0 ? round(($employerCount / $totalUsers) * 100, 2) : 0;
                    $candidatePercentage = $totalUsers > 0 ? round(($candidateCount / $totalUsers) * 100, 2) : 0;
                    @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Admins</span>
                            <span>{{ $adminCount }}</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-danger progress-admin" data-percent="{{ $adminPercentage }}">
                                <span class="sr-only">{{ $adminPercentage }}% Complete</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Employers</span>
                            <span>{{ $employerCount }}</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-success progress-employer" data-percent="{{ $employerPercentage }}">
                                <span class="sr-only">{{ $employerPercentage }}% Complete</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Candidates</span>
                            <span>{{ $candidateCount }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-primary progress-candidate" data-percent="{{ $candidatePercentage }}">
                                <span class="sr-only">{{ $candidatePercentage }}% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Jobs Table -->
    @if(\App\Models\Job::where('status', 'pending')->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Jobs Pending Approval</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Category</th>
                                    <th>Posted Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Job::where('status', 'pending')->take(10)->get() as $job)
                                <tr>
                                    <td>{{ $job->title }}</td>
                                    <td>{{ $job->employer->company_name ?? $job->employer->name }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($job->category) }}</span></td>
                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.jobs.approve', $job) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success me-1">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.jobs.reject', $job) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Users Modal -->
<div class="modal fade" id="usersModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\User::latest()->take(20)->get() as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'employer' ? 'success' : 'primary') }}">{{ ucfirst($user->role) }}</span></td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Modal -->
<div class="modal fade" id="statsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">System Statistics</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Job Categories</h6>
                        @php
                        $categories = \App\Models\Job::select('category', \DB::raw('count(*) as total'))
                        ->groupBy('category')
                        ->get();
                        @endphp
                        @foreach($categories as $category)
                        <div class="d-flex justify-content-between">
                            <span>{{ ucfirst($category->category) }}</span>
                            <span>{{ $category->total }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-6">
                        <h6>Application Status</h6>
                        @php
                        $statuses = \App\Models\Application::select('status', \DB::raw('count(*) as total'))
                        ->groupBy('status')
                        ->get();
                        @endphp
                        @foreach($statuses as $status)
                        <div class="d-flex justify-content-between">
                            <span>{{ ucfirst($status->status) }}</span>
                            <span>{{ $status->total }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set progress bar widths
        const adminBar = document.querySelector('.progress-admin');
        const employerBar = document.querySelector('.progress-employer');
        const candidateBar = document.querySelector('.progress-candidate');

        if (adminBar) {
            adminBar.style.width = adminBar.getAttribute('data-percent') + '%';
        }
        if (employerBar) {
            employerBar.style.width = employerBar.getAttribute('data-percent') + '%';
        }
        if (candidateBar) {
            candidateBar.style.width = candidateBar.getAttribute('data-percent') + '%';
        }
    });
</script>
@endsection