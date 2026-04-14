@extends('layouts.admin')

@section('page_title', 'Application Settings')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="fw-bold m-0">Global Settings</h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Site Name</label>
                <input type="text" class="form-control" value="{{ config('app.name') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Maintenance Mode</label>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">Off</label>
                </div>
            </div>
            <div class="col-12 mt-4">
                <button class="btn btn-primary fw-bold px-4">Save Configuration</button>
            </div>
        </div>
    </div>
</div>
@endsection
