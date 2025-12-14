@extends('layouts.app')

@section('title', 'Item Details')

@section('content')
<div class="py-4 sm:py-6 px-4 max-w-7xl mx-auto">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 sm:mb-6">
        <div class="p-4 sm:p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $item->name }}</h1>
                <p class="text-gray-600 mt-1">Code: {{ $item->item_code }}</p>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('items.edit', $item) }}" class="flex-1 sm:flex-none bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded text-center">Edit</a>
                @endif
                <a href="{{ route('items.index') }}" class="flex-1 sm:flex-none bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded text-center">Back to List</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- Item Information -->
        <div class="lg:col-span-2">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-4">Item Information</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <strong>Item Code:</strong><br>
                            {{ $item->item_code }}
                        </div>
                        <div>
                            <strong>Item Name:</strong><br>
                            {{ $item->name }}
                        </div>
                        <div>
                            <strong>Category:</strong><br>
                            {{ $item->category_label }}
                        </div>
                        <div>
                            <strong>Unit of Measure:</strong><br>
                            {{ $item->unit_of_measure }}
                        </div>
                        <div>
                            <strong>Availability:</strong><br>
                            @if($item->is_available)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Available
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Unavailable
                                </span>
                            @endif
                        </div>
                        <div>
                            <strong>Created:</strong><br>
                            {{ $item->created_at->format('M d, Y') }}
                        </div>
                    </div>

                    @if($item->description)
                    <div class="mt-4">
                        <strong>Description:</strong><br>
                        <p class="text-gray-700 mt-1">{{ $item->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Distribution History -->
            <div class="mt-4 sm:mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-4">Distribution History</h2>
                    
                    @php
                        // Filter out items without distribution or beneficiary
                        $validDistributionItems = $item->distributionItems->filter(function($distItem) {
                            return $distItem->distribution && $distItem->distribution->beneficiary;
                        });
                    @endphp

                    @if($validDistributionItems->count() > 0)
                        <!-- Mobile View -->
                        <div class="block lg:hidden space-y-4">
                            @foreach($validDistributionItems->take(10) as $distItem)
                            <div class="border rounded-lg p-4 hover:bg-gray-50">
                                <div class="text-sm text-gray-600 space-y-2">
                                    <p><strong>Date:</strong> {{ $distItem->distribution->distribution_date->format('Y-m-d') }}</p>
                                    <p><strong>Beneficiary:</strong> 
                                        <a href="{{ route('beneficiaries.show', $distItem->distribution->beneficiary) }}" class="text-blue-600 hover:underline">
                                            {{ $distItem->distribution->beneficiary->full_name }}
                                        </a>
                                    </p>
                                    <p><strong>Quantity:</strong> {{ number_format($distItem->quantity, 2) }} {{ $distItem->unit }}</p>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('distributions.show', $distItem->distribution) }}" 
                                       class="text-blue-600 hover:text-blue-900 font-medium text-sm">
                                        View Distribution →
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Desktop View -->
                        <div class="hidden lg:block overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Beneficiary</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($validDistributionItems->take(10) as $distItem)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            {{ $distItem->distribution->distribution_date->format('Y-m-d') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('beneficiaries.show', $distItem->distribution->beneficiary) }}" class="text-blue-600 hover:underline">
                                                {{ $distItem->distribution->beneficiary->full_name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            {{ number_format($distItem->quantity, 2) }} {{ $distItem->unit }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('distributions.show', $distItem->distribution) }}" class="text-blue-600 hover:underline">View</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($validDistributionItems->count() > 10)
                        <p class="text-gray-500 text-sm mt-4">
                            Showing 10 of {{ $validDistributionItems->count() }} total distributions
                        </p>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-400 text-6xl mb-4">📦</div>
                            <p class="text-gray-500">No distribution history for this item.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Statistics</h3>
                    
                    <div class="mb-4">
                        <strong class="text-sm">Total Distributions:</strong><br>
                        <span class="text-3xl font-bold text-blue-600">{{ $validDistributionItems->count() }}</span>
                    </div>

                    <div class="mb-4">
                        <strong class="text-sm">Total Quantity Distributed:</strong><br>
                        <span class="text-3xl font-bold text-green-600">
                            {{ number_format($validDistributionItems->sum('quantity'), 2) }} {{ $item->unit_of_measure }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <strong class="text-sm">Last Distribution:</strong><br>
                        @if($validDistributionItems->count() > 0)
                            <span class="text-gray-900">
                                {{ $validDistributionItems->sortByDesc('created_at')->first()->distribution->distribution_date->format('M d, Y') }}
                            </span>
                        @else
                            <span class="text-gray-500">N/A</span>
                        @endif
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
            <!-- Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Actions</h3>
                    
                    <form action="{{ route('items.destroy', $item) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this item? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                            Delete Item
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection