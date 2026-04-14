@extends('layouts.app')

@section('content')
<main style="background-color: var(--app-grey-bg); min-height: 100vh;" class="d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm p-4 rounded-4">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Create an Account</h4>
                        <p class="text-muted">Join us today to find your dream job.</p>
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

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Full Name</label>
                            <input type="text" name="name" class="form-control p-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Enter your full name">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Email address</label>
                            <input type="email" name="email" class="form-control p-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Password</label>
                            <input type="password" name="password" class="form-control p-3 @error('password') is-invalid @enderror" required placeholder="Create a password">
                        </div>
                        <div class="mb-4">
                            <label class="fw-bold mb-1">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control p-3" required placeholder="Confirm your password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-3" style="background-color: var(--app-blue);">Register</button>
                    </form>

                    <div class="text-center mt-3">
                        <p>Already have an account? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Sign in here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
