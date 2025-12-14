@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <!-- Page Title -->
    <div class="bg-white rounded-lg shadow mb-4 sm:mb-6 p-4 sm:p-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-center text-gray-800">DASHBOARD</h1>
    </div>

    <!-- Statistics Cards with Glow Effect -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-4 sm:mb-6">
        <!-- Total Beneficiaries -->
        <div class="bg-blue-500 rounded-lg shadow-lg p-4 sm:p-6 text-white transition-all duration-300 hover:shadow-2xl hover:shadow-blue-500/50 hover:scale-105 cursor-pointer">
            <div class="text-xs sm:text-sm font-medium mb-2 opacity-90">Total Beneficiaries</div>
            <div class="text-3xl sm:text-5xl font-bold">{{ $totalBeneficiaries }}</div>
        </div>

        <!-- Active Beneficiaries -->
        <div class="bg-green-500 rounded-lg shadow-lg p-4 sm:p-6 text-white transition-all duration-300 hover:shadow-2xl hover:shadow-green-500/50 hover:scale-105 cursor-pointer">
            <div class="text-xs sm:text-sm font-medium mb-2 opacity-90">Active Beneficiaries</div>
            <div class="text-3xl sm:text-5xl font-bold">{{ $activeBeneficiaries }}</div>
        </div>

        <!-- Distributions This Month -->
        <div class="bg-orange-500 rounded-lg shadow-lg p-4 sm:p-6 text-white sm:col-span-2 lg:col-span-1 transition-all duration-300 hover:shadow-2xl hover:shadow-orange-500/50 hover:scale-105 cursor-pointer">
            <div class="text-xs sm:text-sm font-medium mb-2 opacity-90">Distributions This Month</div>
            <div class="text-3xl sm:text-5xl font-bold">{{ $distributionsThisMonth }}</div>
        </div>
    </div>

    <!-- Recent Distributions -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Recent Distributions</h2>
                <a href="{{ route('distributions.create') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded font-medium text-center text-sm sm:text-base transition-all hover:shadow-lg">
                    + New Record
                </a>
            </div>

            @if($recentDistributions->count() > 0)
                <!-- Mobile View -->
                <div class="block sm:hidden space-y-4">
                    @foreach($recentDistributions as $distribution)
                    <div class="border rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $distribution->beneficiary->full_name }}</p>
                                <p class="text-sm text-gray-600">{{ $distribution->distribution_date->format('M d, Y') }}</p>
                            </div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $distribution->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($distribution->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($distribution->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">
                            {{ $distribution->distributionItems->count() }} items • 
                            {{ number_format($distribution->distributionItems->sum('quantity'), 0) }} total
                        </p>
                    </div>
                    @endforeach
                </div>

                <!-- Desktop View -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Beneficiary</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($recentDistributions as $distribution)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4 text-sm text-gray-900">{{ $distribution->distribution_date->format('Y-m-d') }}</td>
                                <td class="px-4 py-4 text-sm text-gray-900">{{ $distribution->beneficiary->full_name }}</td>
                                <td class="px-4 py-4 text-sm text-gray-900">{{ $distribution->distributionItems->count() }} items</td>
                                <td class="px-4 py-4 text-sm text-gray-900">{{ number_format($distribution->distributionItems->sum('quantity'), 0) }} total</td>
                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        {{ $distribution->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($distribution->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($distribution->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8 sm:py-12">
                    <div class="text-4xl sm:text-6xl mb-4">📦</div>
                    <p class="text-gray-500 text-base sm:text-lg">No distributions recorded yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection