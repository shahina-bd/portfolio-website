@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Skill Details</h2>

    <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary mb-3">Back</a>

    <div class="card">
        <div class="card-body">

            <p><strong>ID:</strong> {{ $skill->id }}</p>

            <p><strong>Type:</strong> {{ $skill->type }}</p>

            <p><strong>Skill Name:</strong> {{ $skill->skill_name }}</p>

            <p><strong>Description:</strong></p>
            <p>{{ $skill->short_description }}</p>

            <p><strong>Project Link:</strong></p>
            <a href="{{ $skill->project_link }}" target="_blank">
                {{ $skill->project_link }}
            </a>

            <p><strong>Status:</strong>
                @if($skill->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </p>

            <p><strong>Created At:</strong> {{ $skill->created_at }}</p>

        </div>
    </div>

</div>
@endsection