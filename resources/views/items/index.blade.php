@extends('layouts.app')

@section('title', 'Food Items')

@section('content')
<div class="py-4 md:py-6 px-4 md:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">FOOD ITEMS CATALOG</h1>
                    <p class="text-sm text-gray-600 mt-1">Manage your food inventory items</p>
                </div>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('items.create') }}" 
                   class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded shadow transition whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add New Item
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <form method="GET" action="{{ route('items.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" 
                               name="search" 
                               id="search"
                               placeholder="Search by code or name..." 
                               value="{{ request('search') }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <!-- Category Filter -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category" 
                                id="category"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Categories</option>
                            <option value="canned_goods" {{ request('category') === 'canned_goods' ? 'selected' : '' }}>Canned Goods</option>
                            <option value="fresh_produce" {{ request('category') === 'fresh_produce' ? 'selected' : '' }}>Fresh Produce</option>
                            <option value="dairy" {{ request('category') === 'dairy' ? 'selected' : '' }}>Dairy</option>
                            <option value="grains" {{ request('category') === 'grains' ? 'selected' : '' }}>Grains</option>
                            <option value="protein" {{ request('category') === 'protein' ? 'selected' : '' }}>Protein</option>
                            <option value="beverages" {{ request('category') === 'beverages' ? 'selected' : '' }}>Beverages</option>
                            <option value="snacks" {{ request('category') === 'snacks' ? 'selected' : '' }}>Snacks</option>
                            <option value="condiments" {{ request('category') === 'condiments' ? 'selected' : '' }}>Condiments</option>
                            <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <!-- Availability Filter -->
                    <div>
                        <label for="availability" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="availability" 
                                id="availability"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Status</option>
                            <option value="1" {{ request('availability') === '1' ? 'selected' : '' }}>Available</option>
                            <option value="0" {{ request('availability') === '0' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="flex flex-col sm:flex-row gap-2">
                    <button type="submit" 
                            class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded font-medium transition">
                        Apply Filters
                    </button>
                    @if(request()->hasAny(['search', 'category', 'availability']))
                        <a href="{{ route('items.index') }}" 
                           class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded font-medium transition text-center">
                            Clear Filters
                        </a>
                    @endif
                    <div class="flex-1"></div>
                    <span class="text-sm text-gray-600 self-center">
                        Showing {{ $items->count() }} of {{ $items->total() }} items
                    </span>
                </div>
            </form>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 md:p-6">
            @if($items->count() > 0)
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($items as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $item->item_code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:text-blue-900 font-medium text-sm">
                                        {{ $item->name }}
                                    </a>
                                    @if($item->description)
                                        <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($item->description, 50) }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <span class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $item->category_label }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $item->unit_of_measure }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item->is_available)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Available
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Unavailable
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-3">
                                    <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('items.edit', $item) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                        <button onclick="deleteItem({{ $item->id }}, '{{ $item->name }}')" class="text-red-600 hover:text-red-900">Delete</button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden space-y-4">
                    @foreach($items as $item)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                    {{ $item->name }}
                                </a>
                                <p class="text-xs text-gray-500 mt-1">{{ $item->item_code }}</p>
                            </div>
                            @if($item->is_available)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Available
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Unavailable
                                </span>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-sm mb-3">
                            <div>
                                <span class="text-gray-500">Category:</span>
                                <span class="font-medium ml-1">{{ $item->category_label }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Unit:</span>
                                <span class="font-medium ml-1">{{ $item->unit_of_measure }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-3 border-t border-gray-200">
                            <a href="{{ route('items.show', $item) }}" class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white text-sm py-1.5 rounded">
                                View
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('items.edit', $item) }}" class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white text-sm py-1.5 rounded">
                                    Edit
                                </a>
                                <button onclick="deleteItem({{ $item->id }}, '{{ $item->name }}')" class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white text-sm py-1.5 rounded">
                                    Delete
                                </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $items->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No items found</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        @if(request()->hasAny(['search', 'category', 'availability']))
                            Try adjusting your filters or search terms.
                        @else
                            Get started by creating a new food item.
                        @endif
                    </p>
                    @if(auth()->user()->isAdmin() && !request()->hasAny(['search', 'category', 'availability']))
                    <div class="mt-6">
                        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add First Item
                        </a>
                    </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Form (hidden) -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteItem(itemId, itemName) {
    if (confirm(`Are you sure you want to delete "${itemName}"? This action cannot be undone.`)) {
        const form = document.getElementById('deleteForm');
        form.action = `/items/${itemId}`;
        form.submit();
    }
}
</script>
@endsection