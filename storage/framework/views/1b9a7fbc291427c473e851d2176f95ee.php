

<?php $__env->startSection('title', 'Beneficiary Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 py-3 px-3 sm:py-6 sm:px-4 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header Card -->
        <div class="bg-white rounded-lg shadow-md mb-4 p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">
                <div class="flex-1">
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800"><?php echo e($beneficiary->full_name); ?></h1>
                    <p class="text-gray-600 text-sm sm:text-base mt-1">ID: <?php echo e($beneficiary->beneficiary_id); ?></p>
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="<?php echo e(route('beneficiaries.edit', $beneficiary)); ?>" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-center font-medium transition-colors text-sm sm:text-base">
                        Edit
                    </a>
                    <button onclick="confirmDelete()" 
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-center font-medium transition-colors text-sm sm:text-base">
                        Delete
                    </button>
                    <a href="<?php echo e(route('beneficiaries.index')); ?>" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-center font-medium transition-colors text-sm sm:text-base">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
            <!-- Personal Information (Left - 2 columns on desktop) -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Personal Information Card -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-gray-200">Personal Information</h2>
                        
                        <!-- Info Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Full Name:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->full_name); ?></p>
                            </div>
                            
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Date of Birth:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->date_of_birth?->format('F d, Y') ?? 'N/A'); ?></p>
                            </div>
                            
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Gender:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e(ucfirst($beneficiary->gender ?? 'N/A')); ?></p>
                            </div>
                            
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Contact:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->contact_number); ?></p>
                            </div>
                            
                            <div class="bg-gray-50 p-3 rounded-lg sm:col-span-2">
                                <strong class="text-sm text-gray-600">Email:</strong>
                                <p class="text-base text-gray-900 mt-1 break-words"><?php echo e($beneficiary->email ?? 'N/A'); ?></p>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="mt-4 bg-blue-50 p-4 rounded-lg">
                            <strong class="text-sm text-gray-700">Address:</strong>
                            <p class="text-base text-gray-900 mt-2"><?php echo e($beneficiary->address); ?></p>
                            <p class="text-sm text-gray-700 mt-1">
                                <?php echo e($beneficiary->barangay ? 'Brgy. ' . $beneficiary->barangay . ', ' : ''); ?><?php echo e($beneficiary->city); ?>

                                <?php echo e($beneficiary->postal_code ? ' ' . $beneficiary->postal_code : ''); ?>

                            </p>
                        </div>
                    </div>
                </div>

                <!-- Household Information Card -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-gray-200">Household Information</h2>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Household Size:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->household_size); ?></p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Monthly Income:</strong>
                                <p class="text-base text-gray-900 mt-1">
                                    <?php echo e($beneficiary->monthly_income ? '₱' . number_format($beneficiary->monthly_income, 2) : 'N/A'); ?>

                                </p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Employment Status:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->employment_status ? ucwords(str_replace('_', ' ', $beneficiary->employment_status)) : 'N/A'); ?></p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">PWD Status:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->pwd_status ? 'Yes' : 'No'); ?></p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Senior Citizen:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->senior_citizen_status ? 'Yes' : 'No'); ?></p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600">Solo Parent:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->solo_parent_status ? 'Yes' : 'No'); ?></p>
                            </div>
                        </div>

                        <?php if($beneficiary->household_members): ?>
                        <div class="mt-4 bg-purple-50 p-4 rounded-lg">
                            <strong class="text-sm text-gray-700">Household Members:</strong>
                            <p class="text-base text-gray-900 mt-2 whitespace-pre-line"><?php echo e($beneficiary->household_members); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Additional Information Card -->
                <?php if($beneficiary->dietary_restrictions || $beneficiary->special_needs || $beneficiary->notes): ?>
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-gray-200">Additional Information</h2>
                        
                        <?php if($beneficiary->dietary_restrictions): ?>
                        <div class="mb-4 bg-yellow-50 p-4 rounded-lg">
                            <strong class="text-sm text-gray-700">Dietary Restrictions:</strong>
                            <p class="text-base text-gray-900 mt-2 whitespace-pre-line"><?php echo e($beneficiary->dietary_restrictions); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if($beneficiary->special_needs): ?>
                        <div class="mb-4 bg-green-50 p-4 rounded-lg">
                            <strong class="text-sm text-gray-700">Special Needs:</strong>
                            <p class="text-base text-gray-900 mt-2 whitespace-pre-line"><?php echo e($beneficiary->special_needs); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if($beneficiary->notes): ?>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <strong class="text-sm text-gray-700">Notes:</strong>
                            <p class="text-base text-gray-900 mt-2 whitespace-pre-line"><?php echo e($beneficiary->notes); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Status & Stats (Right - 1 column on desktop) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-4 sm:p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b-2 border-gray-200">Status & Statistics</h3>
                        
                        <!-- Status Badge -->
                        <div class="mb-4">
                            <strong class="text-sm text-gray-600 block mb-2">Status:</strong>
                            <?php if($beneficiary->status === 'active'): ?>
                                <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            <?php elseif($beneficiary->status === 'inactive'): ?>
                                <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                            <?php else: ?>
                                <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                            <?php endif; ?>
                        </div>

                        <!-- Stats -->
                        <div class="space-y-3">
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600 block">Total Distributions:</strong>
                                <p class="text-2xl font-bold text-blue-600 mt-1"><?php echo e($beneficiary->distributions->count()); ?></p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600 block">Registered:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->created_at->format('M d, Y')); ?></p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg">
                                <strong class="text-sm text-gray-600 block">Registered By:</strong>
                                <p class="text-base text-gray-900 mt-1"><?php echo e($beneficiary->registeredBy->name ?? 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribution History -->
        <div class="mt-4 lg:mt-6 bg-white rounded-lg shadow-md">
            <div class="p-4 sm:p-6">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-gray-200">Distribution History</h2>
                
                <?php if($beneficiary->distributions->count() > 0): ?>
                    <!-- Mobile Card View -->
                    <div class="block lg:hidden space-y-3">
                        <?php $__currentLoopData = $beneficiary->distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $distribution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo e($distribution->distribution_code); ?></p>
                                    <p class="text-sm text-gray-600"><?php echo e($distribution->distribution_date->format('M d, Y')); ?></p>
                                </div>
                                <?php if($distribution->status === 'completed'): ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Complete</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800"><?php echo e(ucfirst($distribution->status)); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <p class="text-sm text-gray-600 mb-3">
                                <strong>Items:</strong> <?php echo e($distribution->distributionItems->count()); ?> items
                            </p>
                            
                            <a href="<?php echo e(route('distributions.show', $distribution)); ?>" 
                               class="block w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-center text-sm transition-colors">
                                View Details
                            </a>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Items</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__currentLoopData = $beneficiary->distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $distribution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($distribution->distribution_date->format('Y-m-d')); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo e($distribution->distribution_code); ?>

                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php echo e($distribution->distributionItems->count()); ?> items
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($distribution->status === 'completed'): ?>
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Complete</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800"><?php echo e(ucfirst($distribution->status)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="<?php echo e(route('distributions.show', $distribution)); ?>" 
                                           class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 sm:py-12">
                        <div class="text-4xl sm:text-6xl mb-4">📦</div>
                        <p class="text-gray-500 text-base sm:text-lg">No distributions recorded yet.</p>
                    </div>
                <?php endif; ?>
            </div>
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
                    Are you sure you want to delete <strong><?php echo e($beneficiary->full_name); ?></strong>? 
                    <?php if($beneficiary->distributions->count() > 0): ?>
                        <span class="block mt-2 text-red-600 font-semibold">
                            Warning: This beneficiary has <?php echo e($beneficiary->distributions->count()); ?> distribution record(s).
                        </span>
                    <?php endif; ?>
                    This action cannot be undone.
                </p>
            </div>
            <div class="items-center px-4 py-3 space-y-2 sm:space-y-0 sm:flex sm:flex-row-reverse sm:space-x-reverse sm:space-x-2">
                <form action="<?php echo e(route('beneficiaries.destroy', $beneficiary)); ?>" method="POST" class="w-full sm:w-auto">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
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
function confirmDelete() {
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeModal();
    }
}

// Close modal on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/beneficiaries/show.blade.php ENDPATH**/ ?>