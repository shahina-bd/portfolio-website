@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Edit Skill</h2>

    <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary mb-3">Back</a>

    <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" name="type" class="form-control" value="{{ $skill->type }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Skill Name</label>
            <input type="text" name="skill_name" class="form-control" value="{{ $skill->skill_name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Short Description</label>
            <textarea name="short_description" class="form-control">{{ $skill->short_description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Project Link</label>
            <input type="url" name="project_link" class="form-control" value="{{ $skill->project_link }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Active Status</label>
            <select name="is_active" class="form-control">
                <option value="1" {{ $skill->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$skill->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Skill</button>

    </form>

</div>
@endsection