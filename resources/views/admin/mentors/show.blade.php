@extends('layouts.admin')

@section('title', 'Mentor Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Mentor Details</h4>
            <div>
                <a href="{{ route('admin.mentors.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                <form action="{{ route('admin.mentors.destroy', $mentor->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Personal Information</h5>
                        <p><strong>Name:</strong> {{ $mentor->full_name }}</p>
                        <p><strong>Email:</strong> {{ $mentor->email }}</p>
                        <p><strong>Phone:</strong> {{ $mentor->phone ?? 'N/A' }}</p>
                        <p><strong>Expertise:</strong> {{ $mentor->expertise }}</p>
                        <p><strong>Experience:</strong> {{ $mentor->years_experience }} years</p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Address Information</h5>
                        <p><strong>Address:</strong> {{ $mentor->address ?? 'N/A' }}</p>
                        <p><strong>City:</strong> {{ $mentor->city ?? 'N/A' }}</p>
                        <p><strong>Registered:</strong> {{ $mentor->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection