<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = User::where('role_id', 2)->latest()->paginate(10);
        return view('admin.mentors.index', compact('mentors'));
    }

    public function create()
    {
        return view('admin.mentors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'expertise' => 'required|string|max:255',
            'years_experience' => 'required|integer|min:1',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['role_id'] = 2; // Mentor role

        User::create($validated);

        return redirect()->route('admin.mentors.index')->with('success', 'Mentor created successfully.');
    }

    public function show(User $mentor)
    {
        return view('admin.mentors.show', compact('mentor'));
    }

    public function destroy(User $mentor)
    {
        $mentor->delete();
        return redirect()->route('admin.mentors.index')->with('success', 'Mentor deleted successfully.');
    }
}