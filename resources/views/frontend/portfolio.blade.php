@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4 text-center">Portfolio Projects</h2>

        <div class="row">
            @foreach($portfolios as $project)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($project->image)
                            <img src="{{ Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset('storage/' . $project->image) }}"
                                class="card-img-top" alt="{{ $project->project_name }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $project->project_name }}</h5>
                            <p class="card-text">{{ $project->description }}</p>
                            <p><strong>Stack:</strong> {{ $project->stack }}</p>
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
@endsection