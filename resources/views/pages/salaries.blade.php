@extends('layouts.app')

@section('content')
<main>
    <section class="py-5 text-center bg-white border-bottom">
        <div class="container">
            <h1 class="fw-bold mb-3">Find a career you'll love</h1>
            <p class="text-muted mb-4">Explore which jobs pay the most and how much you can earn.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="#" class="row g-2">
                        <div class="col-md-5">
                            <label class="d-block text-start fw-bold mb-1">What</label>
                            <input type="text" class="form-control" placeholder="Job title">
                        </div>
                        <div class="col-md-5">
                            <label class="d-block text-start fw-bold mb-1">Where</label>
                            <input type="text" class="form-control" placeholder="City, state, or zip">
                        </div>
                        <div class="col-md-2 d-grid">
                            <label class="mb-1">&nbsp;</label>
                            <button class="btn btn-primary fw-bold" style="background-color: var(--app-blue);">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color: var(--app-grey-bg);">
        <div class="container text-center">
            <h4 class="fw-bold mb-5">Browse top paying jobs by category</h4>
            <div class="row g-4">
                @php
                    $categories = [
                        ['icon' => 'laptop', 'name' => 'Tech & IT', 'salary' => '$95,000'],
                        ['icon' => 'heart-pulse', 'name' => 'Healthcare', 'salary' => '$80,000'],
                        ['icon' => 'calculator', 'name' => 'Finance', 'salary' => '$75,000'],
                        ['icon' => 'briefcase', 'name' => 'Business', 'salary' => '$85,000'],
                        ['icon' => 'tools', 'name' => 'Engineering', 'salary' => '$90,000'],
                        ['icon' => 'megaphone', 'name' => 'Marketing', 'salary' => '$65,000'],
                    ];
                @endphp
                @foreach($categories as $cat)
                <div class="col-md-4 col-lg-2">
                    <div class="bg-white p-4 rounded shadow-sm">
                        <i class="bi bi-{{ $cat['icon'] }} fs-2 text-primary mb-3"></i>
                        <h6 class="fw-bold">{{ $cat['name'] }}</h6>
                        <p class="text-muted small mb-0">Avg: <span class="fw-bold text-dark">{{ $cat['salary'] }}</span></p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
