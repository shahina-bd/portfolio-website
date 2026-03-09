@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">My Skills</h2>

    <div class="row">
        @foreach($skills as $skill)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $skill->skill_name }}</h5>
                        <p class="card-text">{{ $skill->short_description }}</p>
                        <div class="progress mt-3">
                            <div class="progress-bar" role="progressbar" style="width: {{ $skill->percentage }}%;" aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0" aria-valuemax="100">
                                {{ $skill->percentage }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection