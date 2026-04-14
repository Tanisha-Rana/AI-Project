@extends('layouts.app')

@section('content')
<main>
    <!-- Search Section -->
    <section class="search-container bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <form action="{{ route('jobs.search') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <label class="fw-bold mb-1">What</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control" name="q" placeholder="Job title, keywords, or company">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="fw-bold mb-1">Where</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" name="l" placeholder="City, state, zip code, or &quot;remote&quot;">
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <label class="mb-1 d-none d-md-block">&nbsp;</label>
                            <button type="submit" class="btn btn-find">Find jobs</button>
                        </div>
                    </form>
                    <div class="mt-3 text-center">
                        <a href="#" class="text-decoration-none fw-bold" style="color: var(--app-blue);">Post your resume</a>
                        <span class="text-muted"> - It only takes a few seconds</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5" style="background-color: var(--app-grey-bg); min-height: 100vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Job feed <span class="text-muted fw-normal" style="font-size: 0.9rem;">- based on your interests</span></h5>
                    </div>

                    <!-- Job Feed -->
                    @forelse($jobs as $job)
                    <div class="job-card bg-white shadow-sm">
                        <span class="badge bg-danger mb-2">new</span>
                        <h2 class="h5 mb-1"><a href="{{ route('jobs.search', ['q' => $job->title]) }}" class="job-title">{{ $job->title }}</a></h2>
                        <div class="company-name">{{ $job->company }}</div>
                        <div class="job-meta">
                            <span>{{ $job->location }}</span>
                        </div>
                        @if($job->salary)
                            <div class="salary-tag mt-2">{{ $job->salary }} a year</div>
                        @endif
                        <div class="mt-3 text-muted small mb-3">
                            {{ Str::limit($job->description, 150) }}
                        </div>
                        <div class="d-flex justify-content-between align-items-center posted-date">
                            <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                            <i class="bi bi-heart fs-5"></i>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <p class="text-muted">No jobs available at the moment.</p>
                    </div>
                    @endforelse

                </div>
            </div>
        </div>
    </section>
</main>

<footer class="py-4 bg-white border-top">
    <div class="container text-center text-muted" style="font-size: 0.9rem;">
        <nav class="mb-3">
            <a href="#" class="text-muted text-decoration-none me-3">Hiring Help Center</a>
            <a href="#" class="text-muted text-decoration-none me-3">Career Advice</a>
            <a href="#" class="text-muted text-decoration-none me-3">Browse Jobs</a>
            <a href="#" class="text-muted text-decoration-none">About</a>
        </nav>
        <p>&copy; 2026 {{ config('app.name') }} - Job Search for Everyone</p>
    </div>
</footer>
@endsection
