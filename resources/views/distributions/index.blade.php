@extends('layouts.app')

@section('title', 'Distributions')

@section('content')
<div class="py-6">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
            <h1 class="text-3xl font-bold text-gray-800">DISTRIBUTION RECORDS</h1>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <a href="{{ route('distributions.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-block">
                        + Record New Distribution
                    </a>
                </div>
                <form method="GET" action="{{ route('distributions.index') }}" class="flex flex-col md:flex-row gap-2">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" 
                           placeholder="Start Date" class="border rounded px-4 py-2">
                    <input type="date" name="end_date" value="{{ request('end_date') }}" 
                           placeholder="End Date" class="border rounded px-4 py-2">
                    <select name="status" class="border rounded px-4 py-2">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded">Filter</button>
                    @if(request()->hasAny(['start_date', 'end_date', 'status']))
                        <a href="{{ route('distributions.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Clear</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            @if($distributions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Beneficiary</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($distributions as $dist)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $dist->distribution_date->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $dist->distribution_code }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('beneficiaries.show', $dist->beneficiary) }}" class="text-blue-600 hover:underline">
                                        {{ $dist->beneficiary->full_name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $dist->distributionItems->count() }} items</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($dist->status === 'completed')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Complete</span>
                                    @elseif($dist->status === 'pending')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('distributions.show', $dist) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                    @if($dist->status !== 'cancelled')
                                        <a href="{{ route('distributions.edit', $dist) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $distributions->links() }}</div>
            @else
                <p class="text-gray-500 text-center py-8">No distributions found.</p>
            @endif
        </div>
    </div>
</div>
@endsection