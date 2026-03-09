@extends('layouts.app')

@section('content')
<div class="container">

<h2>Add Portfolio Project</h2>

<form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label>Project Name</label>
<input type="text" name="project_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Stack / Technology</label>
<input type="text" name="stack" class="form-control" placeholder="e.g. PHP, Laravel, Vue.js">
</div>

<div class="mb-3">
<label>Project Link</label>
<input type="text" name="project_link" class="form-control">
</div>

<div class="mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="is_active" class="form-control">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>
</div>

<input type="hidden" name="user_id" value="{{ auth()->id() ?? 1 }}">

<button class="btn btn-success">Save</button>

</form>
</div>
@endsection