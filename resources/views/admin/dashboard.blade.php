@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
           
            
            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-item">
                 <h4 class="mb-0">   <i class="fas fa-home me-1"></i> Dashboard
                </a>
                 </h4>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <!-- Users Card -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card splash-info-card">
            <div class="card-body dd-flex align-items-center">
                <div class="icon-info">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div class="icon-info-text">
                    <h5 class="splash-title">Registered Users</h5>
                    <h4 class="splash-card-title">{{ $stats['users_count'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Mentors Card -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card splash-info-card">
            <div class="card-body dd-flex align-items-center">
                <div class="icon-info">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-check">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <polyline points="17 11 19 13 23 9"></polyline>
                    </svg>
                </div>
                <div class="icon-info-text">
                    <h5 class="splash-title">Mentors</h5>
                    <h4 class="splash-card-title">{{ $stats['mentors_count'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Cars Card -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card splash-info-card">
            <div class="card-body dd-flex align-items-center">
                <div class="icon-info">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-truck">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <div class="icon-info-text">
                    <h5 class="splash-title">Cars Listed</h5>
                    <h4 class="splash-card-title">{{ $stats['cars_count'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Makes/Models Card -->
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card splash-info-card">
            <div class="card-body dd-flex align-items-center">
                <div class="icon-info">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-list">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                </div>
                <div class="icon-info-text">
                    <h5 class="splash-title">Makes/Models</h5>
                    <h4 class="splash-card-title">{{ $stats['makes_count'] }}/{{ $stats['models_count'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users Section -->
<div class="row">
    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card chart-card">
            <div class="card-header">
                <h4>Recent Users</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body pb-4">
                <div class="chart-holder">
                    <div class="table-responsive">
                        <table class="table table-styled mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                <tr>
                                    <td>
                                        <span class="img-thumb">
                                            <img src="{{ asset('assets/images/default-user.png') }}" alt="{{ $user->first_name }}">
                                            <span class="ml-2">{{ $user->first_name }} {{ $user->last_name }}</span>
                                        </span>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td class="relative">
                                        <a class="action-btn" href="{{ route('admin.dashboard', $user->id) }}">
                                            <svg class="default-size" viewBox="0 0 341.333 341.333">
                                                <g>
                                                    <g>
                                                        <g>
                                                            <path d="M170.667,85.333c23.573,0,42.667-19.093,42.667-42.667C213.333,19.093,194.24,0,170.667,0S128,19.093,128,42.667 C128,66.24,147.093,85.333,170.667,85.333z"></path>
                                                            <path d="M170.667,128C147.093,128,128,147.093,128,170.667s19.093,42.667,42.667,42.667s42.667-19.093,42.667-42.667 S194.24,128,170.667,128z"></path>
                                                            <path d="M170.667,256C147.093,256,128,275.093,128,298.667c0,23.573,19.093,42.667,42.667,42.667s42.667-19.093,42.667-42.667 C213.333,275.093,194.24,256,170.667,256z"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Mentors Section -->
    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card chart-card">
            <div class="card-header">
                <h4>Recent Mentors</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body pb-4">
                <div class="chart-holder">
                    <div class="table-responsive">
                        <table class="table table-styled mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Expertise</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMentors as $mentor)
                                <tr>
                                    <td>
                                        <span class="img-thumb">
                                            <img src="{{ asset('assets/images/default-user.png') }}" alt="{{ $mentor->first_name }}">
                                            <span class="ml-2">{{ $mentor->first_name }} {{ $mentor->last_name }}</span>
                                        </span>
                                    </td>
                                    <td>{{ $mentor->email }}</td>
                                    <td>{{ $mentor->expertise ?? 'N/A' }}</td>
                                    <td class="relative">
                                        <a class="action-btn" href="{{ route('admin.dashboard', $mentor->id) }}">
                                            <svg class="default-size" viewBox="0 0 341.333 341.333">
                                                <g>
                                                    <g>
                                                        <g>
                                                            <path d="M170.667,85.333c23.573,0,42.667-19.093,42.667-42.667C213.333,19.093,194.24,0,170.667,0S128,19.093,128,42.667 C128,66.24,147.093,85.333,170.667,85.333z"></path>
                                                            <path d="M170.667,128C147.093,128,128,147.093,128,170.667s19.093,42.667,42.667,42.667s42.667-19.093,42.667-42.667 S194.24,128,170.667,128z"></path>
                                                            <path d="M170.667,256C147.093,256,128,275.093,128,298.667c0,23.573,19.093,42.667,42.667,42.667s42.667-19.093,42.667-42.667 C213.333,275.093,194.24,256,170.667,256z"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Cars Section -->
<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card chart-card">
            <div class="card-header">
                <h4>Recently Listed Cars</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body pb-4">
                <div class="chart-holder">
                    <div class="table-responsive">
                        <table class="table table-styled mb-0">
                            <thead>
                                <tr>
                                    <th>Make</th>
                                    <th>Model</th>
                                    <th>Year</th>
                                    <th>Owner</th>
                                    <th>Listed On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentCars as $car)
                                <tr>
                                    <td>{{ $car->make->name ?? 'N/A' }}</td>
                                    <td>{{ $car->model->name ?? 'N/A' }}</td>
                                    <td>{{ $car->year ?? 'N/A' }}</td>
                                    <td>
                                        <span class="img-thumb">
                                            <img src="{{ asset('assets/images/default-user.png') }}" alt="{{ $car->user->first_name ?? 'N/A' }}">
                                            <span class="ml-2">{{ $car->user->first_name ?? 'N/A' }}</span>
                                        </span>
                                    </td>
                                    <td>{{ $car->created_at->format('d/m/Y') }}</td>
                                    <td class="relative">
                                        <a class="action-btn" href="{{ route('admin.dashboard', $car->id) }}">
                                            <svg class="default-size" viewBox="0 0 341.333 341.333">
                                                <g>
                                                    <g>
                                                        <g>
                                                            <path d="M170.667,85.333c23.573,0,42.667-19.093,42.667-42.667C213.333,19.093,194.24,0,170.667,0S128,19.093,128,42.667 C128,66.24,147.093,85.333,170.667,85.333z"></path>
                                                            <path d="M170.667,128C147.093,128,128,147.093,128,170.667s19.093,42.667,42.667,42.667s42.667-19.093,42.667-42.667 S194.24,128,170.667,128z"></path>
                                                            <path d="M170.667,256C147.093,256,128,275.093,128,298.667c0,23.573,19.093,42.667,42.667,42.667s42.667-19.093,42.667-42.667 C213.333,275.093,194.24,256,170.667,256z"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection