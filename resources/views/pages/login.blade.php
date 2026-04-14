@extends('layouts.app')

@section('content')
<main style="background-color: var(--app-grey-bg); min-height: 100vh;" class="d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm p-4 rounded-4">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Welcome Back</h4>
                        <p class="text-muted">Sign in to your account.</p>
                    </div>
                    
                    @if($errors->any())
                        <div class="alert alert-danger border-0">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Email address</label>
                            <input type="email" name="email" class="form-control p-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Enter your email">
                        </div>
                        <div class="mb-4">
                            <label class="fw-bold mb-1">Password</label>
                            <input type="password" name="password" class="form-control p-3 @error('password') is-invalid @enderror" required placeholder="Enter your password">
                        </div>
                        <div class="mb-4 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-3" style="background-color: var(--app-blue);">Sign In</button>
                    </form>

                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="{{ route('register') }}" class="fw-bold text-decoration-none">Register here</a></p>
                    </div>

                    <div class="d-flex align-items-center mb-4 mt-4">
                        <hr class="flex-grow-1">
                        <span class="mx-3 text-muted">or</span>
                        <hr class="flex-grow-1">
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-dark py-2 fw-bold d-flex align-items-center justify-content-center">
                            <i class="bi bi-google me-2"></i> Continue with Google
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
