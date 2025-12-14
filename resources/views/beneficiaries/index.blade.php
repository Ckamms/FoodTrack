@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <!-- Page Title -->
    <div class="bg-white rounded-lg shadow mb-4 sm:mb-6 p-4 sm:p-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-center text-gray-800">BENEFICIARY LIST</h1>
    </div>

    <!-- Search and Add Button -->
    <div class="bg-white rounded-lg shadow mb-4 sm:mb-6 p-4 sm:p-6">
        <div class="flex flex-col gap-4">
            <!-- Add Button -->
            <a href="{{ route('beneficiaries.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-3 sm:py-2 rounded font-medium text-center w-full sm:w-auto">
                + Add New Beneficiary
            </a>
            
            <!-- Search Form -->
            <form method="GET" action="{{ route('beneficiaries.index') }}" class="flex flex-col sm:flex-row gap-2">
                <input type="text" 
                       name="search" 
                       placeholder="Search by name, ID, or contact..." 
                       value="{{ request('search') }}"
                       class="flex-1 border rounded px-4 py-2 text-sm sm:text-base">
                
                <select name="status" class="border rounded px-4 py-2 text-sm sm:text-base">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm sm:text-base">
                    Search
                </button>
                
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('beneficiaries.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded text-center text-sm sm:text-base">
                        Clear
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Beneficiaries List -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6">
            @if($beneficiaries->count() > 0)
                <!-- Mobile Card View -->
                <div class="block lg:hidden space-y-4">
                    @foreach($beneficiaries as $beneficiary)
                    <div class="border rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 text-lg">{{ $beneficiary->full_name }}</p>
                                <p class="text-sm text-gray-600">{{ $beneficiary->beneficiary_id }}</p>
                            </div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $beneficiary->status === 'active' ? 'bg-green-100 text-green-800' : 
                                   ($beneficiary->status === 'inactive' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($beneficiary->status) }}
                            </span>
                        </div>
                        
                        <div class="space-y-2 mb-3">
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span class="text-gray-700">{{ $beneficiary->contact_number }}</span>
                            </div>
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="text-gray-700">Household: {{ $beneficiary->household_size }}</span>
                            </div>
                        </div>

                        <div class="flex gap-2 justify-end">
                            <a href="{{ route('beneficiaries.show', $beneficiary) }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                View
                            </a>
                            <a href="{{ route('beneficiaries.edit', $beneficiary) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                Edit
                            </a>
                            <button onclick="confirmDelete('{{ $beneficiary->id }}', '{{ $beneficiary->full_name }}')" 
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                Delete
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Desktop Table View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Household</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($beneficiaries as $beneficiary)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $beneficiary->beneficiary_id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $beneficiary->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $beneficiary->contact_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 text-center">{{ $beneficiary->household_size }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        {{ $beneficiary->status === 'active' ? 'bg-green-100 text-green-800' : 
                                           ($beneficiary->status === 'inactive' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($beneficiary->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        <a href="{{ route('beneficiaries.show', $beneficiary) }}" 
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                            View
                                        </a>
                                        <a href="{{ route('beneficiaries.edit', $beneficiary) }}" 
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                            Edit
                                        </a>
                                        <button onclick="confirmDelete('{{ $beneficiary->id }}', '{{ $beneficiary->full_name }}')" 
                                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $beneficiaries->links() }}
                </div>

                <!-- Results Info -->
                <p class="text-gray-600 text-xs sm:text-sm mt-4 text-center sm:text-left">
                    Showing {{ $beneficiaries->firstItem() }}-{{ $beneficiaries->lastItem() }} of {{ $beneficiaries->total() }} beneficiaries
                </p>
            @else
                <div class="text-center py-8 sm:py-12">
                    <div class="text-4xl sm:text-6xl mb-4">👥</div>
                    <p class="text-gray-500 text-base sm:text-lg">No beneficiaries found.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-5">Delete Beneficiary</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete <strong id="deleteBeneficiaryName"></strong>? 
                    This action cannot be undone.
                </p>
            </div>
            <div class="items-center px-4 py-3 space-y-2 sm:space-y-0 sm:flex sm:flex-row-reverse sm:space-x-reverse sm:space-x-2">
                <form id="deleteForm" method="POST" class="w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Delete
                    </button>
                </form>
                <button onclick="closeModal()" class="w-full sm:w-auto px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(beneficiaryId, beneficiaryName) {
    document.getElementById('deleteBeneficiaryName').textContent = beneficiaryName;
    document.getElementById('deleteForm').action = '/beneficiaries/' + beneficiaryId;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeModal();
    }
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>
@endsection