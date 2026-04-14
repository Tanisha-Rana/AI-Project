@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 mb-4 rounded-4">
                <div class="text-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem; background-color: var(--app-blue) !important;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}{{ strtoupper(substr(strrchr(Auth::user()->name, " "), 1, 1)) ?: '' }}
                    </div>
                </div>
                <h5 class="fw-bold text-center mb-1">{{ Auth::user()->name }}</h5>
                <p class="text-muted text-center small mb-3">{{ Auth::user()->email }}</p>
                <div class="badge bg-light text-dark mb-3 d-block py-2 rounded-pill">{{ ucfirst(Auth::user()->role) }}</div>
                <button class="btn btn-outline-primary btn-sm w-100 fw-bold rounded-3">Update Profile</button>
            </div>

            <div class="list-group shadow-sm border-0 rounded-4 overflow-hidden">
                <a href="#" class="list-group-item list-group-item-action active border-0 py-3" style="background-color: var(--app-blue);"><i class="bi bi-person me-2"></i> My Profile</a>
                <a href="#" class="list-group-item list-group-item-action border-0 py-3"><i class="bi bi-card-list me-2"></i> My Applications</a>
                <a href="#" class="list-group-item list-group-item-action border-0 py-3"><i class="bi bi-heart me-2"></i> Saved Jobs</a>
                <a href="#" class="list-group-item list-group-item-action border-0 py-3"><i class="bi bi-gear me-2"></i> Settings</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="card border-0 shadow-sm p-4 mb-4 rounded-4">
                <h4 class="fw-bold mb-4">My Resume</h4>
                
                @if(Auth::user()->resume)
                    <div class="d-flex align-items-center p-3 border rounded-3 mb-3 bg-light">
                        <i class="bi bi-file-earmark-pdf fs-2 text-danger me-3"></i>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">My_Resume.pdf</h6>
                            <p class="text-muted small mb-0">Uploaded on {{ Auth::user()->updated_at->format('M d, Y') }}</p>
                        </div>
                        <a href="{{ Storage::url(Auth::user()->resume) }}" target="_blank" class="btn btn-sm btn-light border rounded-2"><i class="bi bi-download me-1"></i> Download</a>
                        <a href="{{ route('resume') }}" class="btn btn-sm btn-light border ms-2 text-primary rounded-2"><i class="bi bi-arrow-repeat me-1"></i> Replace</a>
                    </div>
                @else
                    <div class="text-center py-4 border rounded-3 border-dashed mb-3" style="border: 2px dashed #dee2e6;">
                        <i class="bi bi-file-earmark-arrow-up display-4 text-muted mb-3 d-block"></i>
                        <p class="text-muted">No resume uploaded yet.</p>
                        <a href="{{ route('resume') }}" class="btn btn-sm btn-primary fw-bold px-4 rounded-3">Upload Now</a>
                    </div>
                @endif
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h4 class="fw-bold mb-4">Recent Applications</h4>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase fw-bold text-muted">
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $app)
                            <tr>
                                <td><h6 class="fw-bold mb-0 text-primary">{{ $app->job->title }}</h6></td>
                                <td>{{ $app->job->company }}</td>
                                <td class="small text-muted">{{ $app->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge rounded-pill 
                                        {{ $app->status == 'hired' ? 'bg-success' : 
                                           ($app->status == 'rejected' ? 'bg-danger' : 
                                           ($app->status == 'applied' ? 'bg-info text-dark' : 'bg-warning text-dark')) }} px-3">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="text-end"><button class="btn btn-sm btn-outline-secondary">Details</button></td>
                            </tr>
                            @empty
                            <tr class="border-transparent">
                                <td colspan="5" class="text-center py-4 text-muted">You haven't applied to any jobs yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
