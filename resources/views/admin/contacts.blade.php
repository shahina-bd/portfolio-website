@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Contacts Management</h1>
    <a href="{{ route('contacts.create') }}" class="btn btn-primary">Add Contact</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Link</th>
                <th>New Column</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact->id }}</td>
                <td>{{ $contact->link }}</td>
                <td>{{ $contact->new_column }}</td>
                <td>
                    <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-info">View</a>
                    <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline;">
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
