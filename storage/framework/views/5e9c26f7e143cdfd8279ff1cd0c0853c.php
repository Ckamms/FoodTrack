

<?php $__env->startSection('title', 'Distribution Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Distribution Details</h1>
                <p class="text-gray-600 mt-1"><?php echo e($distribution->distribution_code); ?></p>
            </div>
            <div class="flex gap-2">
                <?php if($distribution->status !== 'cancelled'): ?>
                    <a href="<?php echo e(route('distributions.edit', $distribution)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</a>
                <?php endif; ?>
                <a href="<?php echo e(route('distributions.index')); ?>" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Back to List</a>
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
                            <?php echo e($distribution->distribution_code); ?>

                        </div>
                        <div>
                            <strong>Distribution Date:</strong><br>
                            <?php echo e($distribution->distribution_date->format('F d, Y')); ?>

                        </div>
                        <div>
                            <strong>Beneficiary:</strong><br>
                            <a href="<?php echo e(route('beneficiaries.show', $distribution->beneficiary)); ?>" class="text-blue-600 hover:underline">
                                <?php echo e($distribution->beneficiary->full_name); ?>

                            </a>
                        </div>
                        <div>
                            <strong>Distributed By:</strong><br>
                            <?php echo e($distribution->distributedBy->name); ?>

                        </div>
                        <div>
                            <strong>Status:</strong><br>
                            <?php if($distribution->status === 'completed'): ?>
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            <?php elseif($distribution->status === 'pending'): ?>
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                            <?php else: ?>
                                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <strong>Recorded:</strong><br>
                            <?php echo e($distribution->created_at->setTimezone('Asia/Manila')->format('M d, Y g:i:s A')); ?>

                            <span class="text-xs text-gray-500 block"><?php echo e($distribution->created_at->diffForHumans()); ?></span>
                        </div>
                    </div>

                    <?php if($distribution->notes): ?>
                    <div class="mt-4">
                        <strong>Notes:</strong><br>
                        <p class="text-gray-700 mt-1"><?php echo e($distribution->notes); ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if($distribution->status === 'cancelled'): ?>
                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded">
                        <strong class="text-red-800">Cancellation Reason:</strong><br>
                        <p class="text-red-700 mt-1"><?php echo e($distribution->cancellation_reason); ?></p>
                        <p class="text-sm text-red-600 mt-2">
                            Cancelled by <?php echo e($distribution->cancelledBy->name); ?> on <?php echo e($distribution->cancelled_at->format('M d, Y g:i A')); ?>

                        </p>
                    </div>
                    <?php endif; ?>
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
                                <?php $__currentLoopData = $distribution->distributionItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $distItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo e($distItem->item->name); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo e($distItem->item->category_label); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e(number_format($distItem->quantity, 2)); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo e($distItem->unit); ?>

                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 pt-4 border-t">
                        <p class="text-gray-700">
                            <strong>Total Items:</strong> <?php echo e($distribution->distributionItems->count()); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div>
            <?php if($distribution->status !== 'cancelled'): ?>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Actions</h3>
                    
                    <button onclick="document.getElementById('cancelModal').classList.remove('hidden')" 
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded mb-2">
                        Cancel Distribution
                    </button>
                    
                    <form action="<?php echo e(route('distributions.destroy', $distribution)); ?>" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this distribution? This cannot be undone.')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="w-full bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded">
                            Delete Record
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Beneficiary Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 mb-2">Beneficiary Information</h3>
                    <p class="text-sm text-gray-600 mb-2"><?php echo e($distribution->beneficiary->full_name); ?></p>
                    <p class="text-sm text-gray-600 mb-2"><?php echo e($distribution->beneficiary->contact_number); ?></p>
                    <p class="text-sm text-gray-600 mb-2">Household: <?php echo e($distribution->beneficiary->household_size); ?> members</p>
                    <a href="<?php echo e(route('beneficiaries.show', $distribution->beneficiary)); ?>" 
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
        <form action="<?php echo e(route('distributions.cancel', $distribution)); ?>" method="POST">
            <?php echo csrf_field(); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/distributions/show.blade.php ENDPATH**/ ?>