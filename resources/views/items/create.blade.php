@extends('layouts.app')

@section('title', 'Add New Item')

@section('content')
<div class="py-4 md:py-6 px-4 md:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Add New Food Item</h1>
            <p class="text-sm text-gray-600 mt-1">Fill in the details below to add a new item to the catalog</p>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 md:p-6">
            <form action="{{ route('items.store') }}" method="POST" id="itemForm">
                @csrf

                <div class="space-y-6">
                    <!-- Item Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Item Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}" 
                               placeholder="e.g., Rice, Canned Sardines, Cooking Oil"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm md:text-base" 
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category and Unit Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select name="category" 
                                    id="category" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm md:text-base" 
                                    required>
                                <option value="">Select Category</option>
                                <option value="canned_goods" {{ old('category') === 'canned_goods' ? 'selected' : '' }}>Canned Goods</option>
                                <option value="fresh_produce" {{ old('category') === 'fresh_produce' ? 'selected' : '' }}>Fresh Produce</option>
                                <option value="dairy" {{ old('category') === 'dairy' ? 'selected' : '' }}>Dairy</option>
                                <option value="grains" {{ old('category') === 'grains' ? 'selected' : '' }}>Grains</option>
                                <option value="protein" {{ old('category') === 'protein' ? 'selected' : '' }}>Protein</option>
                                <option value="beverages" {{ old('category') === 'beverages' ? 'selected' : '' }}>Beverages</option>
                                <option value="snacks" {{ old('category') === 'snacks' ? 'selected' : '' }}>Snacks</option>
                                <option value="condiments" {{ old('category') === 'condiments' ? 'selected' : '' }}>Condiments</option>
                                <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unit of Measure -->
                        <div>
                            <label for="unit_of_measure" class="block text-sm font-medium text-gray-700 mb-2">
                                Unit of Measure <span class="text-red-500">*</span>
                            </label>
                            <select name="unit_of_measure" 
                                    id="unit_of_measure" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm md:text-base" 
                                    required>
                                <option value="kg" {{ old('unit_of_measure') === 'kg' ? 'selected' : '' }}>Kilograms (kg)</option>
                                <option value="pcs" {{ old('unit_of_measure') === 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                                <option value="liters" {{ old('unit_of_measure') === 'liters' ? 'selected' : '' }}>Liters</option>
                                <option value="grams" {{ old('unit_of_measure') === 'grams' ? 'selected' : '' }}>Grams</option>
                                <option value="ml" {{ old('unit_of_measure') === 'ml' ? 'selected' : '' }}>Milliliters (ml)</option>
                                <option value="packs" {{ old('unit_of_measure') === 'packs' ? 'selected' : '' }}>Packs</option>
                                <option value="cans" {{ old('unit_of_measure') === 'cans' ? 'selected' : '' }}>Cans</option>
                                <option value="bottles" {{ old('unit_of_measure') === 'bottles' ? 'selected' : '' }}>Bottles</option>
                            </select>
                            @error('unit_of_measure')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4" 
                                  placeholder="Optional: Add any additional details about this item..."
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm md:text-base">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">You can add details like brand, specifications, or storage requirements</p>
                    </div>

                    <!-- Info Box -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-blue-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Note:</strong> A unique item code will be automatically generated when you create this item.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-6 md:mt-8 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('items.index') }}" 
                       class="w-full sm:w-auto bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded transition text-center">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded transition shadow hover:shadow-lg">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Create Item
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('itemForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const category = document.getElementById('category').value;
    const unit = document.getElementById('unit_of_measure').value;
    
    if (!name || !category || !unit) {
        e.preventDefault();
        alert('Please fill in all required fields (marked with *)');
        return false;
    }
});
</script>
@endsection