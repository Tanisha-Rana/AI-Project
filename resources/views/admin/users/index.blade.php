@extends('layouts.admin')

@section('page_title', 'Manage Users')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0">All Users</h5>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary fw-bold"><i class="bi bi-person-plus me-2"></i> Add New User</a>
    </div>
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-0 mb-0">{{ session('success') }}</div>
        @endif
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined At</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold">{{ $user->name }}</div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge rounded-pill 
                                {{ $user->role == 'admin' ? 'bg-danger-subtle text-danger' : 
                                   ($user->role == 'recruiter' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info') }} px-3">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm text-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
