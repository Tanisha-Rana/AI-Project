@extends('layouts.app')

@section('content')
<main>
    <section class="py-5" style="background-color: #002b5c; color: white;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="fw-bold display-4 mb-3">You're here to hire.<br>We're here to help.</h1>
                    <p class="lead mb-4">Post your job, interview candidates, and make offers all on {{ config('app.name') }}. Start today and get your first candidates in minutes.</p>
                    <a href="#" class="btn btn-primary btn-lg fw-bold px-5" style="background-color: var(--app-blue); border-color: var(--app-blue);">Post a job</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-5">Hiring made easy</h2>
            <div class="row g-5">
                <div class="col-md-4">
                    <div class="mb-4 text-primary"><i class="bi bi-rocket-takeoff display-4"></i></div>
                    <h4 class="fw-bold">1. Post your job</h4>
                    <p class="text-muted">Create a job post in minutes. We'll show it to candidates across the web.</p>
                </div>
                <div class="col-md-4">
                    <div class="mb-4 text-primary"><i class="bi bi-people display-4"></i></div>
                    <h4 class="fw-bold">2. Find matches</h4>
                    <p class="text-muted">We screen candidates and send you the ones that match your requirements.</p>
                </div>
                <div class="col-md-4">
                    <div class="mb-4 text-primary"><i class="bi bi-chat-left-text display-4"></i></div>
                    <h4 class="fw-bold">3. Interview & hire</h4>
                    <p class="text-muted">Message candidates and schedule interviews directly from your dashboard.</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
