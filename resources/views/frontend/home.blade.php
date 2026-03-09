@extends('layouts.app')

@section('content')

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1 class="display-4">Hi, I'm <span class="fw-bold">Your Name</span></h1>
            <p class="lead">I build modern web applications using Laravel, Vue.js, and Bootstrap</p>
            <a href="#portfolio" class="btn btn-light btn-lg mt-3">View Portfolio</a>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-5">
        <div class="container">
            <h2 class="mb-4 text-center">My Skills</h2>
            <div class="row">
                @foreach($skills as $skill)
                    <div class="col-md-4 mb-3">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $skill->skill_name }}</h5>
                                <p class="card-text">{{ $skill->short_description }}</p>
                                <div class="progress mt-3">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $skill->percentage }}%;"
                                        aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ $skill->percentage }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="bg-light py-5">
        <div class="container">
            <h2 class="mb-4 text-center">Portfolio Projects</h2>
            <div class="row">
                @foreach($portfolios as $project)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            @if($project->image)
                                <img src="{{ Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset('storage/' . $project->image) }}"
                                    class="card-img-top" alt="{{ $project->project_name }}"
                                    style="height: 200px; object-fit: cover;">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $project->project_name }}</h5>
                                <p class="card-text">{{ $project->description }}</p>
                                @if($project->project_link)
                                    <a href="{{ $project->project_link }}" target="_blank" class="btn btn-primary btn-sm">View
                                        Project</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container">
            <h2 class="mb-4 text-center">Contact Me</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea name="message" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection