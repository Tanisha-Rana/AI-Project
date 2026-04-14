@extends('layouts.admin')

@section('page_title', 'Edit Job')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="fw-bold m-0 text-primary">Modify Job: {{ $job->title }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.jobs.update', $job) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Job Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $job->title) }}">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Company Name</label>
                            <input type="text" name="company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company', $job->company) }}">
                            @error('company') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Location</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $job->location) }}">
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Job Type</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror">
                                @foreach(['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'] as $type)
                                <option value="{{ $type }}" {{ old('type', $job->type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="pending" {{ old('status', $job->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="active" {{ old('status', $job->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expired" {{ old('status', $job->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Salary</label>
                            <input type="text" name="salary" class="form-control" value="{{ old('salary', $job->salary) }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Job Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="6">{{ old('description', $job->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <a href="{{ route('admin.jobs.index') }}" class="btn btn-light fw-bold me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4">Update Job</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
