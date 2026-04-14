@extends('layouts.admin')

@section('page_title', 'Manage Categories')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0">Job Categories</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary fw-bold"><i class="bi bi-plus-lg me-2"></i> Add New Category</a>
    </div>
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-0 mb-0">{{ session('success') }}</div>
        @endif
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4">Icon</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="ps-4">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi {{ $category->icon ?? 'bi-tag' }} text-primary"></i>
                            </div>
                        </td>
                        <td class="fw-bold">{{ $category->name }}</td>
                        <td class="text-muted">{{ $category->slug }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm text-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">No categories found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 d-flex justify-content-center">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
