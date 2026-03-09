@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Portfolio Details</h2>

    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary mb-3">Back</a>

    <div class="card p-3">

        <p><strong>ID:</strong> {{ $portfolio->id }}</p>
        <p><strong>Project Name:</strong> {{ $portfolio->project_name }}</p>
        <p><strong>Description:</strong></p>
        <p>{{ $portfolio->description }}</p>
        <p><strong>Stack / Technology:</strong> {{ $portfolio->stack }}</p>

        @if($portfolio->image)
        <p><strong>Image:</strong></p>
        <img src="{{ asset('storage/'.$portfolio->image) }}" alt="Project Image" style="max-width:300px;">
        @endif

        <p><strong>Status:</strong>
            @if($portfolio->is_active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-danger">Inactive</span>
            @endif
        </p>

        <p><strong>Created At:</strong> {{ $portfolio->created_at }}</p>
        <p><strong>Updated At:</strong> {{ $portfolio->updated_at }}</p>

    </div>

</div>
@endsection