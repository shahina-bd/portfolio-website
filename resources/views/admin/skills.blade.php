@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Skills Management</h1>
    <a href="{{ route('admin.skills.create') }}" class="btn btn-primary">Add Skill</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Percentage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($skills as $skill)
            <tr>
                <td>{{ $skill->id }}</td>
                <td>{{ $skill->name }}</td>
                <td>{{ $skill->percentage }}%</td>
                <td>
                    <a href="{{ route('admin.skills.show', $skill) }}" class="btn btn-info">View</a>
                    <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
