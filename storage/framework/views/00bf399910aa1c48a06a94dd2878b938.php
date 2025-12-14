

<?php $__env->startSection('title', 'Distributions'); ?>

<?php $__env->startSection('content'); ?>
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
                    <a href="<?php echo e(route('distributions.create')); ?>" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-block">
                        + Record New Distribution
                    </a>
                </div>
                <form method="GET" action="<?php echo e(route('distributions.index')); ?>" class="flex flex-col md:flex-row gap-2">
                    <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" 
                           placeholder="Start Date" class="border rounded px-4 py-2">
                    <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" 
                           placeholder="End Date" class="border rounded px-4 py-2">
                    <select name="status" class="border rounded px-4 py-2">
                        <option value="">All Status</option>
                        <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                        <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="cancelled" <?php echo e(request('status') === 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded">Filter</button>
                    <?php if(request()->hasAny(['start_date', 'end_date', 'status'])): ?>
                        <a href="<?php echo e(route('distributions.index')); ?>" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <?php if($distributions->count() > 0): ?>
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
                            <?php $__currentLoopData = $distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><?php echo e($dist->distribution_date->format('Y-m-d')); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><?php echo e($dist->distribution_code); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="<?php echo e(route('beneficiaries.show', $dist->beneficiary)); ?>" class="text-blue-600 hover:underline">
                                        <?php echo e($dist->beneficiary->full_name); ?>

                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm"><?php echo e($dist->distributionItems->count()); ?> items</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($dist->status === 'completed'): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Complete</span>
                                    <?php elseif($dist->status === 'pending'): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="<?php echo e(route('distributions.show', $dist)); ?>" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                    <?php if($dist->status !== 'cancelled'): ?>
                                        <a href="<?php echo e(route('distributions.edit', $dist)); ?>" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4"><?php echo e($distributions->links()); ?></div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">No distributions found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/distributions/index.blade.php ENDPATH**/ ?>