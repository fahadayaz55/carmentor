<?php

use App\Http\Controllers\Admin\MentorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    return match($user->role_id) {
        1 => redirect()->route('admin.dashboard'),
        2 => redirect()->route('mentor.dashboard'),
        3 => redirect()->route('user.dashboard'),
        default => redirect('/'),
    };
})->middleware(['auth'])->name('dashboard');



//admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
         ->name('admin.dashboard');




 Route::prefix('users')->name('admin.users.')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
    
    // Mentors Management
    Route::prefix('mentors')->name('admin.mentors.')->group(function() {
        Route::get('/', [MentorController::class, 'index'])->name('index');
        Route::get('/create', [MentorController::class, 'create'])->name('create');
        Route::post('/', [MentorController::class, 'store'])->name('store');
        Route::get('/{mentor}', [MentorController::class, 'show'])->name('show');
        Route::delete('/{mentor}', [MentorController::class, 'destroy'])->name('destroy');
    });









});

// Mentor routes
Route::prefix('mentor')->middleware(['auth', 'mentor'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Mentor\DashboardController::class, 'index'])
         ->name('mentor.dashboard');
});

// User routes
Route::prefix('user')->middleware(['auth', 'user'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])
         ->name('user.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
