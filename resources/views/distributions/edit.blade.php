@extends('layouts.app')

@section('title', 'Edit Distribution')

@section('content')
<div class="py-4 md:py-6 px-4 md:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Edit Distribution: {{ $distribution->distribution_code }}</h1>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 md:p-6">
            <form action="{{ route('distributions.update', $distribution) }}" method="POST" id="distributionForm">
                @csrf
                @method('PUT')

                <!-- Distribution Details -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-lg md:text-xl font-bold mb-4">Distribution Details</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- Beneficiary -->
                        <div>
                            <label for="beneficiary_id" class="block text-sm font-medium text-gray-700 mb-2">Select Beneficiary *</label>
                            <select name="beneficiary_id" id="beneficiary_id" class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base" required>
                                <option value="">Search or select beneficiary...</option>
                                @foreach($beneficiaries as $beneficiary)
                                    <option value="{{ $beneficiary->id }}" {{ old('beneficiary_id', $distribution->beneficiary_id) == $beneficiary->id ? 'selected' : '' }}>
                                        {{ $beneficiary->beneficiary_id }} - {{ $beneficiary->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('beneficiary_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- Distribution Date -->
                        <div>
                            <label for="distribution_date" class="block text-sm font-medium text-gray-700 mb-2">Distribution Date *</label>
                            <input type="date" name="distribution_date" id="distribution_date" 
                                   value="{{ old('distribution_date', $distribution->distribution_date->format('Y-m-d')) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base" required>
                            @error('distribution_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base" required>
                                <option value="completed" {{ old('status', $distribution->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ old('status', $distribution->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes / Additional Information</label>
                            <textarea name="notes" id="notes" rows="2" 
                                      class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base">{{ old('notes', $distribution->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Items Distributed -->
                <div class="mb-6 md:mb-8">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4">
                        <h2 class="text-lg md:text-xl font-bold">Items Distributed *</h2>
                        <button type="button" onclick="addItemRow()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm whitespace-nowrap">
                            + Add Item
                        </button>
                    </div>

                    <div id="itemsContainer" class="space-y-3 md:space-y-4">
                        @foreach($distribution->distributionItems as $index => $distItem)
                        <div class="item-row p-3 md:p-4 bg-gray-50 rounded border" data-index="{{ $index }}">
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Item</label>
                                    <select name="items[{{ $index }}][item_id]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                        <option value="">Select item...</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}" {{ $distItem->item_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }} ({{ $item->category_label }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                        <input type="number" name="items[{{ $index }}][quantity]" step="0.01" min="0.01" 
                                               value="{{ $distItem->quantity }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                                        <select name="items[{{ $index }}][unit]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                            <option value="kg" {{ $distItem->unit == 'kg' ? 'selected' : '' }}>kg</option>
                                            <option value="pcs" {{ $distItem->unit == 'pcs' ? 'selected' : '' }}>pcs</option>
                                            <option value="liters" {{ $distItem->unit == 'liters' ? 'selected' : '' }}>liters</option>
                                            <option value="grams" {{ $distItem->unit == 'grams' ? 'selected' : '' }}>grams</option>
                                            <option value="ml" {{ $distItem->unit == 'ml' ? 'selected' : '' }}>ml</option>
                                            <option value="packs" {{ $distItem->unit == 'packs' ? 'selected' : '' }}>packs</option>
                                            <option value="cans" {{ $distItem->unit == 'cans' ? 'selected' : '' }}>cans</option>
                                            <option value="bottles" {{ $distItem->unit == 'bottles' ? 'selected' : '' }}>bottles</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="button" onclick="removeItemRow(this)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded w-full text-sm">
                                    Remove Item
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('items')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4">
                    <a href="{{ route('distributions.show', $distribution) }}" class="w-full sm:w-auto bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                        Cancel
                    </a>
                    <button type="submit" class="w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                        Update Distribution
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let itemRowCount = {{ $distribution->distributionItems->count() }};

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'item-row p-3 md:p-4 bg-gray-50 rounded border';
    newRow.setAttribute('data-index', itemRowCount);
    newRow.innerHTML = `
        <div class="space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item</label>
                <select name="items[${itemRowCount}][item_id]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                    <option value="">Select item...</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->category_label }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" name="items[${itemRowCount}][quantity]" step="0.01" min="0.01" 
                           class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <select name="items[${itemRowCount}][unit]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                        <option value="kg">kg</option>
                        <option value="pcs">pcs</option>
                        <option value="liters">liters</option>
                        <option value="grams">grams</option>
                        <option value="ml">ml</option>
                        <option value="packs">packs</option>
                        <option value="cans">cans</option>
                        <option value="bottles">bottles</option>
                    </select>
                </div>
            </div>
            <button type="button" onclick="removeItemRow(this)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded w-full text-sm">
                Remove Item
            </button>
        </div>
    `;
    container.appendChild(newRow);
    itemRowCount++;
}

function removeItemRow(button) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        button.closest('.item-row').remove();
    } else {
        alert('At least one item is required.');
    }
}

// Form validation before submit
document.getElementById('distributionForm').addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.item-row');
    if (items.length === 0) {
        e.preventDefault();
        alert('Please add at least one item to the distribution.');
        return false;
    }
    
    // Check if all items have values
    let allValid = true;
    items.forEach(function(item) {
        const itemId = item.querySelector('select[name*="[item_id]"]').value;
        const quantity = item.querySelector('input[name*="[quantity]"]').value;
        const unit = item.querySelector('select[name*="[unit]"]').value;
        
        if (!itemId || !quantity || !unit) {
            allValid = false;
        }
    });
    
    if (!allValid) {
        e.preventDefault();
        alert('Please fill in all item fields (Item Name, Quantity, and Unit).');
        return false;
    }
});
</script>
@endsection