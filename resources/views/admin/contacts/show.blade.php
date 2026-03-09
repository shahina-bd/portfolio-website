@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>View Contact Details</h1>

        <div class="card mb-4">
            <div class="card-header">
                Contact #{{ $contact->id }}
            </div>
            <div class="card-body">
                <h5 class="card-title">{{ $contact->name }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">{{ $contact->email }}</h6>
                <p class="card-text border p-3 bg-light">{{ $contact->message }}</p>

                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Link:</strong> {{ $contact->link ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>New Column:</strong> {{ $contact->new_column ?? 'N/A' }}</li>
                    <li class="list-group-item"><strong>Is Active:</strong> <span
                            class="badge bg-{{ $contact->is_active ? 'success' : 'danger' }}">{{ $contact->is_active ? 'Yes' : 'No' }}</span>
                    </li>
                    <li class="list-group-item"><strong>User ID:</strong> {{ $contact->user_id }}</li>
                    <li class="list-group-item"><strong>Created At:</strong> {{ $contact->created_at }}</li>
                    <li class="list-group-item"><strong>Updated At:</strong> {{ $contact->updated_at }}</li>
                </ul>

                <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-warning">Edit</a>

                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete this contact?');">Delete</button>
                </form>

                <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary float-end">Back to List</a>
            </div>
        </div>
    </div>
@endsection