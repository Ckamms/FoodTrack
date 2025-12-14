@extends('layouts.app')

@section('title', 'Add New Beneficiary')

@section('content')
<div class="min-h-screen bg-gray-100 py-3 px-3 sm:py-6 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Page Title -->
        <div class="bg-white rounded-lg shadow-md mb-4 p-4">
            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-center text-gray-800">Add New Beneficiary</h1>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-md">
            <form action="{{ route('beneficiaries.store') }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-5">
                @csrf

                <!-- Personal Information Section -->
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 pb-2 border-b-2 border-gray-200">Personal Information</h2>
                    
                    <div class="space-y-3">
                        <!-- First Name & Last Name -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    First Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" 
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('first_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Last Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" 
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('last_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div>
                            <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
                            <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" 
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('middle_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- Date of Birth & Gender -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                                <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" 
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('date_of_birth')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                <select name="gender" id="gender" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select gender...</option>
                                    <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Contact Number & Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-1">
                                    Contact Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="contact_number" id="contact_number" value="{{ old('contact_number') }}" 
                                       placeholder="09XXXXXXXXX" maxlength="11"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('contact_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="email@example.com"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address Information Section -->
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 pb-2 border-b-2 border-gray-200">Address Information</h2>
                    
                    <div class="space-y-3">
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                Complete Address <span class="text-red-500">*</span>
                            </label>
                            <textarea name="address" id="address" rows="3" 
                                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>{{ old('address') }}</textarea>
                            @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">
                                    City <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="city" id="city" value="{{ old('city', 'Catanduanes') }}" 
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="barangay" class="block text-sm font-medium text-gray-700 mb-1">Barangay</label>
                                <input type="text" name="barangay" id="barangay" value="{{ old('barangay') }}" 
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('barangay')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Postal Code</label>
                                <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code') }}" 
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('postal_code')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Household Information Section -->
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 pb-2 border-b-2 border-gray-200">Household Information</h2>
                    
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="household_size" class="block text-sm font-medium text-gray-700 mb-1">
                                    Household Size <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="household_size" id="household_size" value="{{ old('household_size', 1) }}" min="1"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('household_size')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="monthly_income" class="block text-sm font-medium text-gray-700 mb-1">Monthly Income</label>
                                <input type="number" name="monthly_income" id="monthly_income" value="{{ old('monthly_income') }}" min="0" step="0.01" placeholder="0.00"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('monthly_income')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="employment_status" class="block text-sm font-medium text-gray-700 mb-1">Employment Status</label>
                            <select name="employment_status" id="employment_status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select status...</option>
                                <option value="employed" {{ old('employment_status') === 'employed' ? 'selected' : '' }}>Employed</option>
                                <option value="unemployed" {{ old('employment_status') === 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                                <option value="self_employed" {{ old('employment_status') === 'self_employed' ? 'selected' : '' }}>Self-Employed</option>
                                <option value="retired" {{ old('employment_status') === 'retired' ? 'selected' : '' }}>Retired</option>
                            </select>
                            @error('employment_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div>
                                <label for="pwd_status" class="block text-sm font-medium text-gray-700 mb-1">PWD Status</label>
                                <select name="pwd_status" id="pwd_status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="0" {{ old('pwd_status', '0') == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('pwd_status') == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('pwd_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="senior_citizen_status" class="block text-sm font-medium text-gray-700 mb-1">Senior Citizen</label>
                                <select name="senior_citizen_status" id="senior_citizen_status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="0" {{ old('senior_citizen_status', '0') == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('senior_citizen_status') == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('senior_citizen_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="solo_parent_status" class="block text-sm font-medium text-gray-700 mb-1">Solo Parent</label>
                                <select name="solo_parent_status" id="solo_parent_status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="0" {{ old('solo_parent_status', '0') == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('solo_parent_status') == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('solo_parent_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                    Account Status <span class="text-red-500">*</span>
                                </label>
                                <select name="status" id="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="household_members" class="block text-sm font-medium text-gray-700 mb-1">Household Members</label>
                            <textarea name="household_members" id="household_members" rows="2" placeholder="List household members..."
                                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('household_members') }}</textarea>
                            @error('household_members')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <!-- Additional Information Section -->
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 pb-2 border-b-2 border-gray-200">Additional Information</h2>
                    
                    <div class="space-y-3">
                        <div>
                            <label for="dietary_restrictions" class="block text-sm font-medium text-gray-700 mb-1">Dietary Restrictions</label>
                            <textarea name="dietary_restrictions" id="dietary_restrictions" rows="2" placeholder="Any allergies or dietary restrictions..."
                                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('dietary_restrictions') }}</textarea>
                            @error('dietary_restrictions')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="special_needs" class="block text-sm font-medium text-gray-700 mb-1">Special Needs</label>
                            <textarea name="special_needs" id="special_needs" rows="2" placeholder="Any special requirements..."
                                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('special_needs') }}</textarea>
                            @error('special_needs')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Any additional information about the beneficiary..."
                                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes') }}</textarea>
                            @error('notes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse sm:flex-row gap-3 pt-4 border-t-2 border-gray-200">
                    <a href="{{ route('beneficiaries.index') }}" 
                       class="w-full sm:w-auto sm:flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded-lg text-center transition-colors">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="w-full sm:w-auto sm:flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition-colors shadow-md hover:shadow-lg">
                        Add Beneficiary
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection