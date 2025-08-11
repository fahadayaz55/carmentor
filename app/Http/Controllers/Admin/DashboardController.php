<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarMake;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
{
    $stats = [
        'users_count' => User::where('role_id', 3)->count(),
        'mentors_count' => User::where('role_id', 2)->count(),
        'cars_count' => Car::count(),
        'makes_count' => CarMake::count(),
        'models_count' => CarModel::count(),
    ];

    $recentUsers = User::where('role_id', 3)
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    $recentMentors = User::where('role_id', 2)
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    $recentCars = Car::with(['make', 'model', 'user'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    return view('admin.dashboard', compact(
        'stats',
        'recentUsers',
        'recentMentors',
        'recentCars'
    ));
}
}