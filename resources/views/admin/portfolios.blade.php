@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Portfolios Management</h1>
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">Add Portfolio</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Project Name</th>
                <th>Stack</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($portfolios as $portfolio)
            <tr>
                <td>{{ $portfolio->id }}</td>
                <td>{{ $portfolio->project_name }}</td>
                <td>{{ $portfolio->stack }}</td>
                <td>
                    <a href="{{ route('admin.portfolios.show', $portfolio) }}" class="btn btn-info">View</a>
                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" style="display:inline;">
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
