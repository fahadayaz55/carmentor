<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   public function store(Request $request)
{
    $request->validate([
        'first_name' => ['required', 'string', 'max:255'],
        'last_name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role' => ['required', 'in:2,3'],
         'phone' => '',
    'address'=> '',
    'city'=> '',
        
        // User specific validation
        'car_make' => ['required_if:role,3', 'nullable', 'string'],
        'car_model' => ['required_if:role,3', 'nullable', 'string'],
        'car_year' => ['required_if:role,3', 'nullable', 'integer', 'min:1980', 'max:'.date('Y')],
        
        // Mentor specific validation
        'expertise' => ['required_if:role,2', 'nullable', 'string'],
        'years_experience' => ['required_if:role,2', 'nullable', 'integer', 'min:1']
    ]);

    $userData = [
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role_id' => $request->role,
          'phone' => '',
    'address'=> '',
    'city'=> '',
    ];

    // Add role-specific data
    if ($request->role == 3) { // User
        $userData['car_make'] = $request->car_make;
        $userData['car_model'] = $request->car_model;
        $userData['car_year'] = $request->car_year;
    } else { // Mentor
        $userData['expertise'] = $request->expertise;
        $userData['years_experience'] = $request->years_experience;
    }

    $user = User::create($userData);

    event(new Registered($user));

    Auth::login($user);

    return redirect(RouteServiceProvider::HOME);
}
}
