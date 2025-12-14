@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <!-- Page Title -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <h1 class="text-3xl font-bold text-center text-gray-800">MY PROFILE</h1>
    </div>

    <!-- Profile Information Card -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Profile Information</h2>
            <p class="text-sm text-gray-600 mt-1">View and update your profile information</p>
        </div>
        <div class="p-6">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', auth()->user()->name) }}" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                        @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email', auth()->user()->email) }}" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                        @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Role (Read-only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <input type="text" 
                               value="{{ ucfirst(auth()->user()->role) }}" 
                               class="w-full border border-gray-300 rounded px-4 py-2 bg-gray-100" 
                               disabled>
                    </div>

                    <!-- Account Status (Read-only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Account Status</label>
                        <div class="mt-2">
                            @if(auth()->user()->is_active)
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Member Since:</span>
                            <span class="font-medium">{{ auth()->user()->created_at->format('F d, Y') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium">{{ auth()->user()->updated_at->format('F d, Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded font-medium">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Card -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Change Password</h2>
            <p class="text-sm text-gray-600 mt-1">Update your password to keep your account secure</p>
        </div>
        <div class="p-6">
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password *</label>
                        <input type="password" 
                               name="current_password" 
                               id="current_password" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                        @error('current_password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password *</label>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                        @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password *</label>
                        <input type="password" 
                               name="password_confirmation" 
                               id="password_confirmation" 
                               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" 
                            class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded font-medium">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Only: User Management Link -->
    @if(auth()->user()->isAdmin())
    <div class="mt-6 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold">User Management</h3>
                <p class="text-sm opacity-90 mt-1">Manage staff members and administrators</p>
            </div>
            <a href="{{ route('users.index') }}" 
               class="bg-white text-purple-600 px-6 py-2 rounded font-medium hover:bg-gray-100">
                Manage Users →
            </a>
        </div>
    </div>
    @endif
</div>
@endsection