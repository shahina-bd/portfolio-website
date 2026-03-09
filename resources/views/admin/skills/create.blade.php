@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Create Skill</h2>

    <a href="{{ route('admin.skills.index') }}" class="btn btn-secondary mb-3">Back</a>

    <form action="{{ route('admin.skills.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" name="type" class="form-control" placeholder="Skill / Project">
        </div>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="skill_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Short Description</label>
            <textarea name="short_description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Project Link</label>
            <input type="url" name="project_link" class="form-control" placeholder="https://example.com">
        </div>

        <div class="mb-3">
            <label class="form-label">Percentage</label>
            <input type="number" name="percentage" class="form-control" min="0" max="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Active Status</label>
            <select name="is_active" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        <button type="submit" class="btn btn-success">Save</button>

    </form>

</div>
@endsection