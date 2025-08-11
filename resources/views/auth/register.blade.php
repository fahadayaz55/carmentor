@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80')">
    <div class="w-full max-w-4xl mx-4 bg-white rounded-xl shadow-2xl overflow-hidden">
        <div class="md:flex">
            <!-- Car Image Section -->
            <div class="hidden md:block md:w-1/2 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')">
                <div class="h-full bg-black bg-opacity-40 flex items-center justify-center">
                    <div class="text-center p-8">
                        <h2 class="text-4xl font-bold text-white mb-4">Join Our Car Community</h2>
                        <p class="text-xl text-gray-200">Connect with experts or showcase your vehicle</p>
                    </div>
                </div>
            </div>
            
            <!-- Form Section -->
            <div class="w-full md:w-1/2 p-8">
                <div class="flex justify-center mb-8">
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        <button type="button" id="user-tab" class="px-6 py-3 text-sm font-medium rounded-l-lg focus:outline-none bg-blue-600 text-white">
                            Car Owner
                        </button>
                        <button type="button" id="mentor-tab" class="px-6 py-3 text-sm font-medium rounded-r-lg focus:outline-none bg-gray-200 text-gray-700">
                            Mechanic/Mentor
                        </button>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" id="registration-form">
                    @csrf
                    
                    <!-- Hidden role field -->
                    <input type="hidden" name="role" id="role-field" value="3"> <!-- Default to user -->

                    <!-- Common Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="first_name" :value="__('First Name')" />
                            <x-text-input id="first_name" class="block mt-1 w-full" type="text" name="first_name" :value="old('first_name')" required autofocus />
                            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="last_name" :value="__('Last Name')" />
                            <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name')" required />
                            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>
                    </div>

                    <!-- User Specific Fields -->
                    <div id="user-fields">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Your Car Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <x-input-label for="car_make" :value="__('Car Make')" />
                                <select id="car_make" name="car_make" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Make</option>
                                    @foreach(\App\Models\CarMake::all() as $make)
                                        <option value="{{ $make->name }}">{{ $make->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="car_model" :value="__('Car Model')" />
                                <select id="car_model" name="car_model" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" disabled>
                                    <option value="">Select Model</option>
                                </select>
                            </div>
                            <div>
                                <x-input-label for="car_year" :value="__('Year')" />
                                <select id="car_year" name="car_year" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Year</option>
                                    @for($year = date('Y'); $year >= 1980; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Mentor Specific Fields -->
                    <div id="mentor-fields" class="hidden">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Professional Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="expertise" :value="__('Area of Expertise')" />
                                <select id="expertise" name="expertise" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Expertise</option>
                                    @foreach(\App\Models\ExpertiseArea::all() as $area)
                                        <option value="{{ $area->name }}">{{ $area->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="years_experience" :value="__('Years of Experience')" />
                                <select id="years_experience" name="years_experience" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Experience</option>
                                    @for($years = 1; $years <= 30; $years++)
                                        <option value="{{ $years }}">{{ $years }} {{ $years == 1 ? 'year' : 'years' }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                            {{ __('Already registered?') }}
                        </a>

                        <x-primary-button class="ml-4">
                            {{ __('Register') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Tab switching functionality
    document.getElementById('user-tab').addEventListener('click', function() {
        this.classList.add('bg-blue-600', 'text-white');
        this.classList.remove('bg-gray-200', 'text-gray-700');
        document.getElementById('mentor-tab').classList.add('bg-gray-200', 'text-gray-700');
        document.getElementById('mentor-tab').classList.remove('bg-blue-600', 'text-white');
        
        document.getElementById('user-fields').classList.remove('hidden');
        document.getElementById('mentor-fields').classList.add('hidden');
        document.getElementById('role-field').value = '3'; // User role
    });

    document.getElementById('mentor-tab').addEventListener('click', function() {
        this.classList.add('bg-blue-600', 'text-white');
        this.classList.remove('bg-gray-200', 'text-gray-700');
        document.getElementById('user-tab').classList.add('bg-gray-200', 'text-gray-700');
        document.getElementById('user-tab').classList.remove('bg-blue-600', 'text-white');
        
        document.getElementById('mentor-fields').classList.remove('hidden');
        document.getElementById('user-fields').classList.add('hidden');
        document.getElementById('role-field').value = '2'; // Mentor role
    });

    // Hardcoded car models data
    const carModelsData = {
        'Toyota': ['Camry', 'Corolla', 'RAV4', 'Prius', 'Highlander'],
        'Honda': ['Accord', 'Civic', 'CR-V', 'Pilot', 'Odyssey'],
        'Ford': ['F-150', 'Mustang', 'Explorer', 'Escape', 'Focus'],
        'Chevrolet': ['Silverado', 'Malibu', 'Equinox', 'Tahoe', 'Camaro'],
        'BMW': ['3 Series', '5 Series', 'X5', 'X3', '7 Series'],
        'Mercedes': ['C-Class', 'E-Class', 'S-Class', 'GLC', 'GLE'],
        'Audi': ['A4', 'A6', 'Q5', 'Q7', 'Q3'],
        'Tesla': ['Model 3', 'Model S', 'Model X', 'Model Y', 'Cybertruck']
    };

    // Car model selection
    document.getElementById('car_make').addEventListener('change', function() {
        const make = this.value;
        const modelSelect = document.getElementById('car_model');
        
        modelSelect.innerHTML = '<option value="">Select Model</option>';
        modelSelect.disabled = !make;
        
        if (make && carModelsData[make]) {
            carModelsData[make].forEach(model => {
                const option = new Option(model, model);
                modelSelect.add(option);
            });
        }
    });
</script>
@endpush
@endsection