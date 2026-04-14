@extends('layouts.admin')

@section('page_title', 'Manage Jobs')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0">All Job Listings</h5>
        <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary fw-bold"><i class="bi bi-plus-lg me-2"></i> Create New Job</a>
    </div>
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-0 mb-0">{{ session('success') }}</div>
        @endif
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4">Job Title</th>
                        <th>Company</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold">{{ $job->title }}</div>
                            <div class="small text-muted">{{ $job->location }}</div>
                        </td>
                        <td>{{ $job->company }}</td>
                        <td>{{ $job->type }}</td>
                        <td>
                            <span class="badge rounded-pill 
                                {{ $job->status == 'active' ? 'bg-success-subtle text-success' : 
                                   ($job->status == 'pending' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger') }} px-3">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm text-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No jobs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 d-flex justify-content-center">
            {{ $jobs->links() }}
        </div>
    </div>
</div>
@endsection
