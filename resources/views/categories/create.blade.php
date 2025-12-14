@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<div class="py-4 md:py-6 px-4 md:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">MANAGE CATEGORIES</h1>
                    <p class="text-sm text-gray-600 mt-1">Organize your food items into categories</p>
                </div>
                <a href="{{ route('categories.create') }}" 
                   class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded shadow transition whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Category
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 md:p-6">
            @if($categories->count() > 0)
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($categories as $category)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $category->sort_order }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-sm text-gray-900">{{ $category->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $category->slug }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ Str::limit($category->description, 50) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium">
                                        {{ $category->items_count }} items
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($category->is_active)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-3">
                                    <a href="{{ route('categories.edit', $category) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                    <button onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}', {{ $category->items_count }})" 
                                            class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden space-y-4">
                    @foreach($categories as $category)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                <p class="text-xs text-gray-500 mt-1">{{ $category->slug }}</p>
                            </div>
                            @if($category->is_active)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Inactive
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 mb-3">{{ Str::limit($category->description, 100) }}</p>
                        <div class="grid grid-cols-2 gap-2 text-sm mb-3 pb-3 border-b">
                            <div>
                                <span class="text-gray-500">Order:</span>
                                <span class="font-medium ml-1">{{ $category->sort_order }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Items:</span>
                                <span class="font-medium ml-1">{{ $category->items_count }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('categories.edit', $category) }}" 
                               class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white text-sm py-1.5 rounded">
                                Edit
                            </a>
                            <button onclick="deleteCategory({{ $category->id }}, '{{ $category->name }}', {{ $category->items_count }})" 
                                    class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white text-sm py-1.5 rounded">
                                Delete
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $categories->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No categories</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating your first category.</p>
                    <div class="mt-6">
                        <a href="{{ route('categories.create') }}" 
                           class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add First Category
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Form -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteCategory(categoryId, categoryName, itemCount) {
    let message = `Are you sure you want to delete "${categoryName}"?`;
    if (itemCount > 0) {
        message = `Cannot delete "${categoryName}" because it has ${itemCount} item(s). Please reassign or delete those items first.`;
        alert(message);
        return;
    }
    
    if (confirm(message + ' This action cannot be undone.')) {
        const form = document.getElementById('deleteForm');
        form.action = `/categories/${categoryId}`;
        form.submit();
    }
}
</script>
@endsection