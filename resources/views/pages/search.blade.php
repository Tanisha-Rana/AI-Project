@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <!-- Filters Header -->
    <div class="bg-white border-bottom py-4 shadow-sm">
        <div class="container">
            <form action="{{ route('jobs.search') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0" value="{{ request('q') }}" placeholder="Job title or company">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                        <input type="text" name="l" class="form-control border-start-0" value="{{ request('l') }}" placeholder="City or remote">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="date" class="form-select" onchange="this.form.submit()">
                        <option value="">Date Posted</option>
                        <option value="24h" {{ request('date') == '24h' ? 'selected' : '' }}>Last 24 hours</option>
                        <option value="3d" {{ request('date') == '3d' ? 'selected' : '' }}>Last 3 days</option>
                        <option value="7d" {{ request('date') == '7d' ? 'selected' : '' }}>Last 7 days</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">Job Type</option>
                        @foreach(['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'] as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary fw-bold">Find</button>
                </div>
                
                <div class="col-12 mt-2">
                    <div class="form-check form-switch d-inline-block me-4">
                        <input class="form-check-input" type="checkbox" name="remote" id="remoteSwitch" {{ request('remote') ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="form-check-label small fw-bold" for="remoteSwitch">Remote Only</label>
                    </div>
                    @if(request()->anyFilled(['q', 'l', 'date', 'type', 'remote']))
                        <a href="{{ route('jobs.search') }}" class="small text-danger text-decoration-none fw-bold"><i class="bi bi-x-circle me-1"></i> Clear all filters</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Main Content Area (Split Pane) -->
    <div class="container mt-4">
        <div class="row">
            <!-- Left Pane: Job Cards List (40%) -->
            <div class="col-md-5 col-lg-4" style="height: calc(100vh - 160px); overflow-y: auto;" id="jobListContainer">
                @include('pages.partials.job_list')
            </div>

            <!-- Right Pane: Job Detail View (60%) -->
            <div class="col-md-7 col-lg-8 d-none d-md-block sticky-top" id="jobDetailContainer" style="top: 100px; height: calc(100vh - 120px); overflow-y: auto;">
                @if($jobs->count() > 0)
                @php $firstJob = $jobs->first(); @endphp
                <div class="card border shadow-sm p-4 h-100 rounded-4">
                    <div class="detail-header mb-4">
                        @if(session('success'))
                            <div class="alert alert-success border-0 small py-2 mb-3">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger border-0 small py-2 mb-3">{{ session('error') }}</div>
                        @endif

                        <h1 class="h3 fw-bold mb-1" id="det-title">{{ $firstJob->title }}</h1>
                        <p class="mb-1"><a href="#" class="text-decoration-underline" style="color: var(--app-blue);" id="det-company">{{ $firstJob->company }}</a></p>
                        <p class="text-muted" id="det-location">{{ $firstJob->location }}</p>
                        <div class="mt-3">
                            <form action="{{ route('jobs.apply', $firstJob) }}" method="POST" class="d-inline" id="apply-form">
                                @csrf
                                <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background-color: var(--app-blue);">Apply now</button>
                            </form>
                            <button class="btn btn-light fw-bold px-4 py-2 ms-2"><i class="bi bi-heart"></i></button>
                        </div>
                    </div>

                    <hr>

                    <div class="detail-content py-3">
                        <h5 class="fw-bold mb-3">Job details</h5>
                        <div class="row mb-4">
                            <div class="col-6" id="det-salary-box" style="{{ $firstJob->salary ? '' : 'display:none' }}">
                                <div class="fw-bold small mb-1"><i class="bi bi-cash me-2"></i> Pay</div>
                                <div class="p-2 bg-light rounded d-inline-block small" id="det-salary">{{ $firstJob->salary }}</div>
                            </div>
                            <div class="col-6">
                                <div class="fw-bold small mb-1"><i class="bi bi-briefcase me-2"></i> Job type</div>
                                <div class="p-2 bg-light rounded d-inline-block small" id="det-type">{{ $firstJob->type }}</div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3">Full Job Description</h5>
                        <div class="job-description text-muted" id="det-description">
                            {!! nl2br(e($firstJob->description)) !!}
                        </div>
                    </div>
                </div>
                @else
                <div class="card border shadow-sm p-4 h-100 rounded-4 d-flex align-items-center justify-content-center text-center">
                    <div>
                        <i class="bi bi-search display-1 text-muted opacity-25 mb-3"></i>
                        <h4 class="text-muted">Select a job to see details</h4>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    let searchTimer;
    const searchForm = document.querySelector('form');
    const jobListContainer = document.getElementById('jobListContainer');

    // Live Search on Typing
    searchForm.addEventListener('input', function(e) {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            fetchJobs();
        }, 500); // 500ms debounce
    });

    async function fetchJobs(url = null) {
        const formData = new FormData(searchForm);
        const params = new URLSearchParams(formData);
        const fetchUrl = url || `{{ route('jobs.search') }}?${params.toString()}`;

        try {
            const response = await fetch(fetchUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const html = await response.text();
            jobListContainer.innerHTML = html;
        } catch (err) {
            console.error('Search failed:', err);
        }
    }

    // Handle Pagination Clicks
    document.addEventListener('click', function(e) {
        const pageLink = e.target.closest('.ajax-pagination a');
        if (pageLink) {
            e.preventDefault();
            fetchJobs(pageLink.href);
        }
    });

    // Update Detail View
    async function updateDetail(jobId) {
        // Highlight active card
        document.querySelectorAll('.job-card').forEach(card => card.classList.remove('active-card', 'border-primary', 'border-start', 'border-4'));
        const activeCard = event.currentTarget;
        activeCard.classList.add('active-card', 'border-primary', 'border-start', 'border-4');

        try {
            const response = await fetch(`/jobs/${jobId}/details`);
            const data = await response.json();

            // Update details
            document.getElementById('det-title').innerText = data.title;
            document.getElementById('det-company').innerText = data.company;
            document.getElementById('det-location').innerText = data.location;
            document.getElementById('det-salary').innerText = data.salary;
            document.getElementById('det-type').innerText = data.type;
            document.getElementById('det-description').innerHTML = data.description;
            document.getElementById('apply-form').action = data.apply_url;

            document.getElementById('det-salary-box').style.display = data.salary ? 'block' : 'none';
        } catch (err) {
            console.error('Failed to fetch details:', err);
        }
    }
</script>

<style>
    .job-card {
        border-radius: 12px;
        margin-bottom: 1rem;
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid var(--app-border);
    }
    .job-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-color: #aaa;
    }
    .active-card {
        border-color: var(--app-blue) !important;
        background-color: #f0f4f9 !important;
    }
</style>
@endsection
