@extends('layouts.admin')

@section('title', 'Manage Mentors')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">All Mentors</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.mentors.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add New Mentor
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Expertise</th>
                                <th>Experience</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mentors as $mentor)
                            <tr>
                                <td>{{ $mentor->id }}</td>
                                <td>{{ $mentor->full_name }}</td>
                                <td>{{ $mentor->email }}</td>
                                <td>{{ $mentor->expertise }}</td>
                                <td>{{ $mentor->years_experience }} years</td>
                                <td>
                                    <a href="{{ route('admin.mentors.show', $mentor->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.mentors.destroy', $mentor->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $mentors->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection