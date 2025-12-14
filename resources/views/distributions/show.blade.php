@extends('layouts.app')

@section('title', 'Distribution Details')

@section('content')
<div class="py-6">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Distribution Details</h1>
                <p class="text-gray-600 mt-1">{{ $distribution->distribution_code }}</p>
            </div>
            <div class="flex gap-2">
                @if($distribution->status !== 'cancelled')
                    <a href="{{ route('distributions.edit', $distribution) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</a>
                @endif
                <a href="{{ route('distributions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Back to List</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Distribution Info -->
        <div class="lg:col-span-2">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Distribution Information</h2>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <strong>Distribution Code:</strong><br>
                            {{ $distribution->distribution_code }}
                        </div>
                        <div>
                            <strong>Distribution Date:</strong><br>
                            {{ $distribution->distribution_date->format('F d, Y') }}
                        </div>
                        <div>
                            <strong>Beneficiary:</strong><br>
                            <a href="{{ route('beneficiaries.show', $distribution->beneficiary) }}" class="text-blue-600 hover:underline">
                                {{ $distribution->beneficiary->full_name }}
                            </a>
                        </div>
                        <div>
                            <strong>Distributed By:</strong><br>
                            {{ $distribution->distributedBy->name }}
                        </div>
                        <div>
                            <strong>Status:</strong><br>
                            @if($distribution->status === 'completed')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            @elseif($distribution->status === 'pending')
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                            @endif
                        </div>
                        <div>
                            <strong>Recorded:</strong><br>
                            {{ $distribution->created_at->setTimezone('Asia/Manila')->format('M d, Y g:i:s A') }}
                            <span class="text-xs text-gray-500 block">{{ $distribution->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    @if($distribution->notes)
                    <div class="mt-4">
                        <strong>Notes:</strong><br>
                        <p class="text-gray-700 mt-1">{{ $distribution->notes }}</p>
                    </div>
                    @endif

                    @if($distribution->status === 'cancelled')
                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded">
                        <strong class="text-red-800">Cancellation Reason:</strong><br>
                        <p class="text-red-700 mt-1">{{ $distribution->cancellation_reason }}</p>
                        <p class="text-sm text-red-600 mt-2">
                            Cancelled by {{ $distribution->cancelledBy->name }} on {{ $distribution->cancelled_at->format('M d, Y g:i A') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Items Distributed -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Items Distributed</h2>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($distribution->distributionItems as $distItem)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $distItem->item->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $distItem->item->category_label }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($distItem->quantity, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $distItem->unit }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 pt-4 border-t">
                        <p class="text-gray-700">
                            <strong>Total Items:</strong> {{ $distribution->distributionItems->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div>
            @if($distribution->status !== 'cancelled')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Actions</h3>
                    
                    <button onclick="document.getElementById('cancelModal').classList.remove('hidden')" 
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded mb-2">
                        Cancel Distribution
                    </button>
                    
                    <form action="{{ route('distributions.destroy', $distribution) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this distribution? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded">
                            Delete Record
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Beneficiary Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Beneficiary Information</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $distribution->beneficiary->full_name }}</p>
                    <p class="text-sm text-gray-600 mb-2">{{ $distribution->beneficiary->contact_number }}</p>
                    <p class="text-sm text-gray-600 mb-2">Household: {{ $distribution->beneficiary->household_size }} members</p>
                    <a href="{{ route('beneficiaries.show', $distribution->beneficiary) }}" 
                       class="text-blue-600 hover:underline text-sm">View Full Profile →</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-bold mb-4">Cancel Distribution</h3>
        <form action="{{ route('distributions.cancel', $distribution) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="cancellation_reason" class="block text-sm font-medium text-gray-700 mb-2">
                    Reason for Cancellation *
                </label>
                <textarea name="cancellation_reason" id="cancellation_reason" rows="4" 
                          class="w-full border rounded px-3 py-2" required 
                          placeholder="Please provide a reason for cancelling this distribution..."></textarea>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" 
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">
                    Close
                </button>
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                    Confirm Cancellation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection