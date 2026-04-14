@extends('layouts.app')

@section('content')
<main style="background-color: var(--app-grey-bg); min-height: 100vh;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center bg-white p-5 rounded-4 shadow-sm border">
                <div class="mb-4">
                    <i class="bi bi-file-earmark-person display-1 text-primary"></i>
                </div>
                <h2 class="fw-bold mb-3">Upload your resume</h2>
                <p class="text-muted mb-4 text-start small">Employers will be able to find your profile and contact you with opportunities. We’ll even help you fill out your applications faster.</p>
                
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-3 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(Auth::user()->resume)
                    <div class="alert alert-info border-0 rounded-3 mb-4 d-flex align-items-center justify-content-between p-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                            <div class="text-start">
                                <span class="d-block fw-bold">Resume Uploaded</span>
                                <small class="text-muted">You have already uploaded a resume.</small>
                            </div>
                        </div>
                        <a href="{{ Storage::url(Auth::user()->resume) }}" target="_blank" class="btn btn-sm btn-outline-primary fw-bold">View</a>
                    </div>
                @endif

                <form action="{{ route('resume.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4 border-dashed rounded-4 p-5 text-center position-relative" style="border: 2px dashed #dee2e6; background: #fafafa;">
                        <i class="bi bi-cloud-arrow-up fs-1 text-muted mb-2 d-block"></i>
                        <p class="mb-3 fw-medium">Upload PDF, DOCX, or RTF</p>
                        <p class="text-muted mb-3 small">Max file size: 2MB</p>
                        
                        <label for="resumeInput" class="btn btn-outline-primary fw-bold px-4 mb-0">Select File</label>
                        <input type="file" name="resume" id="resumeInput" class="position-absolute opacity-0 w-100 h-100 top-0 start-0" style="cursor: pointer;" onchange="this.form.submit()">
                        
                        @error('resume')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </form>

                <div class="d-flex align-items-center mb-4">
                    <hr class="flex-grow-1">
                    <span class="mx-3 text-muted">OR</span>
                    <hr class="flex-grow-1">
                </div>

                <button class="btn btn-primary w-100 py-3 rounded-3 fw-bold mb-3" style="background-color: var(--app-blue);">Build your resume</button>
                <p class="small text-muted mb-0">It only takes a few minutes.</p>
            </div>
        </div>
    </div>
</main>
@endsection
