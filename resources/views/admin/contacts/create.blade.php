@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create Contact</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.contacts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea name="message" class="form-control" id="message" rows="4" required>{{ old('message') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="link" class="form-label">Link (Optional)</label>
                <input type="text" name="link" class="form-control" id="link" value="{{ old('link') }}">
            </div>

            <div class="mb-3">
                <label for="new_column" class="form-label">New Column (Optional)</label>
                <input type="text" name="new_column" class="form-control" id="new_column" value="{{ old('new_column') }}">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Is Active?</label>
            </div>

            {{-- Hidden user_id assuming admin is adding on behalf of a user, or we use Auth id in the controller, but given
            validation it needs to be present --}}
            <div class="mb-3">
                <label for="user_id" class="form-label">User ID</label>
                <input type="number" name="user_id" class="form-control" id="user_id"
                    value="{{ old('user_id', auth()->id() ?? 1) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Create Contact</button>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection