@extends('layouts.admin')

@section('page_title', 'Edit Category')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="fw-bold m-0 text-primary">Edit Category: {{ $category->name }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Icon Class (Bootstrap Icons)</label>
                        <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $category->icon) }}">
                        <div class="form-text">Example: bi-code-slash, bi-briefcase, bi-laptop</div>
                        @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-light fw-bold me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
