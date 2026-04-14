@extends('layouts.app')

@section('content')
<main>
    <section class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="fw-bold display-5 mb-3">Find a great place to work</h1>
                    <p class="lead text-muted mb-4">Get the inside scoop on jobs, salaries, top office locations, and CEO insights. Compare best places to work today.</p>
                    <form action="#" class="d-flex gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Company name or job title">
                        </div>
                        <button class="btn btn-primary px-4 fw-bold" style="background-color: var(--app-blue);">Search</button>
                    </form>
                </div>
                <div class="col-md-5 d-none d-md-block">
                    <img src="https://img.freepik.com/free-vector/job-interview-concept-illustration_114360-1677.jpg" class="img-fluid" alt="Companies">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color: var(--app-grey-bg);">
        <div class="container">
            <h4 class="fw-bold mb-4">Popular companies</h4>
            <div class="row g-4">
                @foreach(['TechCorp', 'InnovaSoft', 'GlobalTrade', 'DataStream', 'CloudNine', 'EcoLogic'] as $company)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded p-3 me-3">
                                <i class="bi bi-building fs-3"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-primary">{{ $company }}</h6>
                                <div class="text-warning small">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-half"></i>
                                    <span class="text-muted ms-2">(1.2k reviews)</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted small">Great work environment and competitive benefits. One of the top leaders in the industry.</p>
                        <hr>
                        <a href="#" class="text-decoration-none fw-bold" style="color: var(--app-blue);">View Company</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
