@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Edit Portfolio</h2>

    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-secondary mb-3">Back</a>

    <form action="{{ route('admin.portfolios.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Project Name</label>
            <input type="text" name="project_name" class="form-control" value="{{ $portfolio->project_name }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $portfolio->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Stack / Technology</label>
            <input type="text" name="stack" class="form-control" value="{{ $portfolio->stack }}">
        </div>

        <div class="mb-3">
            <label>Project Link</label>
            <input type="text" name="project_link" class="form-control" value="{{ $portfolio->project_link ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            @if($portfolio->image)
                <img src="{{ asset('storage/'.$portfolio->image) }}" alt="Project Image" style="max-width:200px;" class="mb-2"><br>
            @endif
            <label>Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="is_active" class="form-control">
                <option value="1" {{ $portfolio->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$portfolio->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Portfolio</button>

    </form>

</div>
@endsection