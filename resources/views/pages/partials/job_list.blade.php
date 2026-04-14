<!-- Job List Partials -->
<div class="mb-3">
    <h6 class="fw-bold">Jobs for you <span class="text-muted fw-normal ms-2">{{ $jobs->total() }} results</span></h6>
</div>

@forelse($jobs as $job)
<!-- Job Card -->
<div class="job-card bg-white {{ $loop->first ? 'active-card border-primary border-start border-4' : '' }}" style="{{ $loop->first ? 'border-left-width: 5px !important;' : '' }}" onclick="updateDetail({{ $job->id }})">
    <div class="d-flex justify-content-between">
        <h2 class="h5 mb-1"><a href="#" class="job-title">{{ $job->title }}</a></h2>
        <button class="btn btn-link text-muted p-0"><i class="bi bi-three-dots-vertical"></i></button>
    </div>
    <div class="company-name">{{ $job->company }}</div>
    <div class="job-meta">{{ $job->location }}</div>
    @if($job->salary)
        <div class="salary-tag mt-2">{{ $job->salary }} a year</div>
    @endif
    <div class="mt-3">
        <span class="badge bg-light text-dark border"><i class="bi bi-lightning-fill text-primary"></i> Easily apply</span>
    </div>
    <div class="mt-3 text-muted small">
        {{ Str::limit($job->description, 100) }}
    </div>
    <div class="posted-date d-flex justify-content-between mt-3">
        <span>Posted {{ $job->created_at->diffForHumans() }}</span>
        <i class="bi bi-heart text-muted"></i>
    </div>
</div>
@empty
<div class="text-center py-5">
    <i class="bi bi-search display-3 text-muted opacity-25 mb-3"></i>
    <p class="text-muted">No jobs found matching your criteria.</p>
</div>
@endforelse

<!-- Pagination -->
<div class="mt-4 mb-5 d-flex justify-content-center ajax-pagination">
    {{ $jobs->appends(request()->query())->links() }}
</div>
