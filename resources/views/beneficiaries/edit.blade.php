@extends('layouts.app')

@section('title', 'Edit Beneficiary')

@section('content')
<div class="min-h-screen py-4 md:py-6 px-4 md:px-6 max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <h1 class="text-xl md:text-2xl lg:text-3xl font-bold text-gray-800">Edit Beneficiary: {{ $beneficiary->beneficiary_id }}</h1>
            <p class="text-gray-600 mt-1 text-sm">{{ $beneficiary->full_name }}</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-4 md:p-6 lg:p-8">
            <form action="{{ route('beneficiaries.update', $beneficiary) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Personal Information -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-base md:text-lg lg:text-xl font-bold text-gray-800 mb-3 md:mb-4">Personal Information</h2>
                    
                    <div class="space-y-4">
                        <!-- First Name & Last Name Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1.5">First Name *</label>
                                <input type="text" 
                                       name="first_name" 
                                       id="first_name" 
                                       value="{{ old('first_name', $beneficiary->first_name) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                       required>
                                @error('first_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1.5">Last Name *</label>
                                <input type="text" 
                                       name="last_name" 
                                       id="last_name" 
                                       value="{{ old('last_name', $beneficiary->last_name) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                       required>
                                @error('last_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div>
                            <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-1.5">Middle Name</label>
                            <input type="text" 
                                   name="middle_name" 
                                   id="middle_name" 
                                   value="{{ old('middle_name', $beneficiary->middle_name) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                            @error('middle_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- Contact Number -->
                        <div>
                            <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-1.5">Contact Number *</label>
                            <input type="text" 
                                   name="contact_number" 
                                   id="contact_number" 
                                   value="{{ old('contact_number', $beneficiary->contact_number) }}"
                                   placeholder="09XXXXXXXXX"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                   required>
                            @error('contact_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <!-- Address Information -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-base md:text-lg lg:text-xl font-bold text-gray-800 mb-3 md:mb-4">Address Information</h2>
                    
                    <div class="space-y-4">
                        <!-- Complete Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1.5">Complete Address *</label>
                            <textarea name="address" 
                                      id="address" 
                                      rows="3" 
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                      required>{{ old('address', $beneficiary->address) }}</textarea>
                            @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- City & Barangay Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- City -->
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1.5">City *</label>
                                <input type="text" 
                                       name="city" 
                                       id="city" 
                                       value="{{ old('city', $beneficiary->city) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                       required>
                                @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Barangay -->
                            <div>
                                <label for="barangay" class="block text-sm font-medium text-gray-700 mb-1.5">Barangay</label>
                                <input type="text" 
                                       name="barangay" 
                                       id="barangay" 
                                       value="{{ old('barangay', $beneficiary->barangay) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                                @error('barangay')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Household Information -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-base md:text-lg lg:text-xl font-bold text-gray-800 mb-3 md:mb-4">Household Information</h2>
                    
                    <div class="space-y-4">
                        <!-- Household Size & Monthly Income Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Household Size -->
                            <div>
                                <label for="household_size" class="block text-sm font-medium text-gray-700 mb-1.5">Household Size *</label>
                                <input type="number" 
                                       name="household_size" 
                                       id="household_size" 
                                       value="{{ old('household_size', $beneficiary->household_size) }}"
                                       min="1"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                       required>
                                @error('household_size')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Monthly Income -->
                            <div>
                                <label for="monthly_income" class="block text-sm font-medium text-gray-700 mb-1.5">Monthly Income</label>
                                <input type="number" 
                                       name="monthly_income" 
                                       id="monthly_income" 
                                       value="{{ old('monthly_income', $beneficiary->monthly_income) }}"
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                                @error('monthly_income')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <!-- Employment Status -->
                        <div>
                            <label for="employment_status" class="block text-sm font-medium text-gray-700 mb-1.5">Employment Status</label>
                            <select name="employment_status" 
                                    id="employment_status" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                                <option value="">Select status...</option>
                                <option value="employed" {{ old('employment_status', $beneficiary->employment_status) == 'employed' ? 'selected' : '' }}>Employed</option>
                                <option value="unemployed" {{ old('employment_status', $beneficiary->employment_status) == 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                                <option value="self-employed" {{ old('employment_status', $beneficiary->employment_status) == 'self-employed' ? 'selected' : '' }}>Self-Employed</option>
                                <option value="retired" {{ old('employment_status', $beneficiary->employment_status) == 'retired' ? 'selected' : '' }}>Retired</option>
                            </select>
                            @error('employment_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- Status Checkboxes Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- PWD Status -->
                            <div>
                                <label for="pwd_status" class="block text-sm font-medium text-gray-700 mb-1.5">PWD Status</label>
                                <select name="pwd_status" 
                                        id="pwd_status" 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                                    <option value="0" {{ old('pwd_status', $beneficiary->pwd_status) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('pwd_status', $beneficiary->pwd_status) == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('pwd_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Senior Citizen Status -->
                            <div>
                                <label for="senior_citizen_status" class="block text-sm font-medium text-gray-700 mb-1.5">Senior Citizen</label>
                                <select name="senior_citizen_status" 
                                        id="senior_citizen_status" 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                                    <option value="0" {{ old('senior_citizen_status', $beneficiary->senior_citizen_status) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('senior_citizen_status', $beneficiary->senior_citizen_status) == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('senior_citizen_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Solo Parent Status -->
                            <div>
                                <label for="solo_parent_status" class="block text-sm font-medium text-gray-700 mb-1.5">Solo Parent</label>
                                <select name="solo_parent_status" 
                                        id="solo_parent_status" 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">
                                    <option value="0" {{ old('solo_parent_status', $beneficiary->solo_parent_status) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('solo_parent_status', $beneficiary->solo_parent_status) == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('solo_parent_status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <!-- Account Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Account Status *</label>
                                <select name="status" 
                                        id="status" 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2" 
                                        required>
                                    <option value="active" {{ old('status', $beneficiary->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $beneficiary->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-base md:text-lg lg:text-xl font-bold text-gray-800 mb-3 md:mb-4">Additional Information</h2>
                    
                    <div class="space-y-4">
                        <!-- Current Photo -->
                        @if($beneficiary->photo)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Photo</label>
                            <img src="{{ Storage::url($beneficiary->photo) }}" 
                                 alt="{{ $beneficiary->full_name }}" 
                                 class="w-24 h-24 sm:w-32 sm:h-32 object-cover rounded-lg shadow">
                        </div>
                        @endif


                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1.5">Notes</label>
                            <textarea name="notes" 
                                      id="notes" 
                                      rows="3" 
                                      placeholder="Any additional information about the beneficiary..."
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm px-3 py-2">{{ old('notes', $beneficiary->notes) }}</textarea>
                            @error('notes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('beneficiaries.show', $beneficiary) }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2.5 px-5 rounded text-center text-sm">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2.5 px-5 rounded text-sm">
                        Update Beneficiary
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection