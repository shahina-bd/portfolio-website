@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Contact Details</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $contact->name }}</h5>
            <h6 class="card-subtitle mb-2 text-muted">{{ $contact->email }}</h6>
            <p class="card-text">{{ $contact->message }}</p>
            <p class="text-muted">Received at: {{ $contact->created_at->format('Y-m-d H:i') }}</p>
            <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection