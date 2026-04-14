@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="card card-stat p-4 bg-white border-start border-primary border-4">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-bold text-uppercase">Total Jobs</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_jobs'] }}</div>
                </div>
                <div class="text-primary fs-1"><i class="bi bi-briefcase"></i></div>
            </div>
            <div class="mt-3 small text-success"><i class="bi bi-arrow-up"></i> {{ number_format($stats['total_jobs'] * 0.1, 1) }}% increase</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-4 bg-white border-start border-success border-4">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-bold text-uppercase">Total Users</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_users'] }}</div>
                </div>
                <div class="text-success fs-1"><i class="bi bi-people"></i></div>
            </div>
            <div class="mt-3 small text-success"><i class="bi bi-arrow-up"></i> 5% increase</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-4 bg-white border-start border-warning border-4">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-bold text-uppercase">Categories</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_categories'] }}</div>
                </div>
                <div class="text-warning fs-1"><i class="bi bi-tag"></i></div>
            </div>
            <div class="mt-3 small text-danger"><i class="bi bi-arrow-down"></i> 2% decrease</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-4 bg-white border-start border-info border-4">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-bold text-uppercase">Applications</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_applications'] }}</div>
                </div>
                <div class="text-info fs-1"><i class="bi bi-file-earmark-check"></i></div>
            </div>
            <div class="mt-3 small text-success"><i class="bi bi-arrow-up"></i> 18% increase</div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold m-0">Recent Job Posts</h5>
                <a href="#" class="btn btn-primary btn-sm fw-bold">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4">Job Title</th>
                                <th>Company</th>
                                <th>Status</th>
                                <th>Candidates</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentJobs as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $item->title }}</div>
                                    <div class="small text-muted">{{ $item->location }}</div>
                                </td>
                                <td>{{ $item->company }}</td>
                                <td>
                                    <span class="badge rounded-pill 
                                        {{ $item->status == 'active' ? 'bg-success-subtle text-success' : 
                                           ($item->status == 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') }} px-3">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>0 applicants</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.jobs.edit', $item) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></a>
                                    <button class="btn btn-light btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="fw-bold m-0">Top Categories</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach(['Software Development', 'Marketing', 'Finance', 'Design', 'Customer Support'] as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>{{ $cat }}</span>
                        <span class="badge bg-primary rounded-pill">{{ rand(10, 100) }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
            <div class="card-body p-4">
                <h5 class="fw-bold">New Feature!</h5>
                <p class="small">You can now export all application data directly to Excel with the new report tool.</p>
                <a href="#" class="btn btn-light btn-sm fw-bold">Try Now</a>
            </div>
        </div>
    </div>
</div>
@endsection
