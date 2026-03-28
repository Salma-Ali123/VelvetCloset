@extends('layouts.admin')

@section('title', 'Message from ' . $contact->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4">Message from {{ $contact->name }}</h2>
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 fw-bold">Name:</div>
            <div class="col-md-9">{{ $contact->name }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 fw-bold">Email:</div>
            <div class="col-md-9">{{ $contact->email }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 fw-bold">Date:</div>
            <div class="col-md-9">{{ $contact->created_at->format('F j, Y, g:i a') }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3 fw-bold">Message:</div>
            <div class="col-md-9">
                <div class="p-3 bg-light rounded">
                    {{ $contact->message }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this message?')">
            <i class="fas fa-trash"></i> Delete Message
        </button>
    </form>
</div>
@endsection