

<?php $__env->startSection('title', 'Edit Distribution'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-4 md:py-6 px-4 md:px-0">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4 md:mb-6">
        <div class="p-4 md:p-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Edit Distribution: <?php echo e($distribution->distribution_code); ?></h1>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 md:p-6">
            <form action="<?php echo e(route('distributions.update', $distribution)); ?>" method="POST" id="distributionForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- Distribution Details -->
                <div class="mb-6 md:mb-8">
                    <h2 class="text-lg md:text-xl font-bold mb-4">Distribution Details</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- Beneficiary -->
                        <div>
                            <label for="beneficiary_id" class="block text-sm font-medium text-gray-700 mb-2">Select Beneficiary *</label>
                            <select name="beneficiary_id" id="beneficiary_id" class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base" required>
                                <option value="">Search or select beneficiary...</option>
                                <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($beneficiary->id); ?>" <?php echo e(old('beneficiary_id', $distribution->beneficiary_id) == $beneficiary->id ? 'selected' : ''); ?>>
                                        <?php echo e($beneficiary->beneficiary_id); ?> - <?php echo e($beneficiary->full_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['beneficiary_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Distribution Date -->
                        <div>
                            <label for="distribution_date" class="block text-sm font-medium text-gray-700 mb-2">Distribution Date *</label>
                            <input type="date" name="distribution_date" id="distribution_date" 
                                   value="<?php echo e(old('distribution_date', $distribution->distribution_date->format('Y-m-d'))); ?>" 
                                   class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base" required>
                            <?php $__errorArgs = ['distribution_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base" required>
                                <option value="completed" <?php echo e(old('status', $distribution->status) === 'completed' ? 'selected' : ''); ?>>Completed</option>
                                <option value="pending" <?php echo e(old('status', $distribution->status) === 'pending' ? 'selected' : ''); ?>>Pending</option>
                            </select>
                            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes / Additional Information</label>
                            <textarea name="notes" id="notes" rows="2" 
                                      class="w-full rounded-md border-gray-300 shadow-sm text-sm md:text-base"><?php echo e(old('notes', $distribution->notes)); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Items Distributed -->
                <div class="mb-6 md:mb-8">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4">
                        <h2 class="text-lg md:text-xl font-bold">Items Distributed *</h2>
                        <button type="button" onclick="addItemRow()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm whitespace-nowrap">
                            + Add Item
                        </button>
                    </div>

                    <div id="itemsContainer" class="space-y-3 md:space-y-4">
                        <?php $__currentLoopData = $distribution->distributionItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $distItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="item-row p-3 md:p-4 bg-gray-50 rounded border" data-index="<?php echo e($index); ?>">
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Item</label>
                                    <select name="items[<?php echo e($index); ?>][item_id]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                        <option value="">Select item...</option>
                                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->id); ?>" <?php echo e($distItem->item_id == $item->id ? 'selected' : ''); ?>>
                                                <?php echo e($item->name); ?> (<?php echo e($item->category_label); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                        <input type="number" name="items[<?php echo e($index); ?>][quantity]" step="0.01" min="0.01" 
                                               value="<?php echo e($distItem->quantity); ?>"
                                               class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                                        <select name="items[<?php echo e($index); ?>][unit]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                            <option value="kg" <?php echo e($distItem->unit == 'kg' ? 'selected' : ''); ?>>kg</option>
                                            <option value="pcs" <?php echo e($distItem->unit == 'pcs' ? 'selected' : ''); ?>>pcs</option>
                                            <option value="liters" <?php echo e($distItem->unit == 'liters' ? 'selected' : ''); ?>>liters</option>
                                            <option value="grams" <?php echo e($distItem->unit == 'grams' ? 'selected' : ''); ?>>grams</option>
                                            <option value="ml" <?php echo e($distItem->unit == 'ml' ? 'selected' : ''); ?>>ml</option>
                                            <option value="packs" <?php echo e($distItem->unit == 'packs' ? 'selected' : ''); ?>>packs</option>
                                            <option value="cans" <?php echo e($distItem->unit == 'cans' ? 'selected' : ''); ?>>cans</option>
                                            <option value="bottles" <?php echo e($distItem->unit == 'bottles' ? 'selected' : ''); ?>>bottles</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="button" onclick="removeItemRow(this)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded w-full text-sm">
                                    Remove Item
                                </button>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php $__errorArgs = ['items'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4">
                    <a href="<?php echo e(route('distributions.show', $distribution)); ?>" class="w-full sm:w-auto bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                        Cancel
                    </a>
                    <button type="submit" class="w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                        Update Distribution
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let itemRowCount = <?php echo e($distribution->distributionItems->count()); ?>;

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'item-row p-3 md:p-4 bg-gray-50 rounded border';
    newRow.setAttribute('data-index', itemRowCount);
    newRow.innerHTML = `
        <div class="space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item</label>
                <select name="items[${itemRowCount}][item_id]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                    <option value="">Select item...</option>
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?> (<?php echo e($item->category_label); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" name="items[${itemRowCount}][quantity]" step="0.01" min="0.01" 
                           class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <select name="items[${itemRowCount}][unit]" class="block w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                        <option value="kg">kg</option>
                        <option value="pcs">pcs</option>
                        <option value="liters">liters</option>
                        <option value="grams">grams</option>
                        <option value="ml">ml</option>
                        <option value="packs">packs</option>
                        <option value="cans">cans</option>
                        <option value="bottles">bottles</option>
                    </select>
                </div>
            </div>
            <button type="button" onclick="removeItemRow(this)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded w-full text-sm">
                Remove Item
            </button>
        </div>
    `;
    container.appendChild(newRow);
    itemRowCount++;
}

function removeItemRow(button) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        button.closest('.item-row').remove();
    } else {
        alert('At least one item is required.');
    }
}

// Form validation before submit
document.getElementById('distributionForm').addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.item-row');
    if (items.length === 0) {
        e.preventDefault();
        alert('Please add at least one item to the distribution.');
        return false;
    }
    
    // Check if all items have values
    let allValid = true;
    items.forEach(function(item) {
        const itemId = item.querySelector('select[name*="[item_id]"]').value;
        const quantity = item.querySelector('input[name*="[quantity]"]').value;
        const unit = item.querySelector('select[name*="[unit]"]').value;
        
        if (!itemId || !quantity || !unit) {
            allValid = false;
        }
    });
    
    if (!allValid) {
        e.preventDefault();
        alert('Please fill in all item fields (Item Name, Quantity, and Unit).');
        return false;
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/distributions/edit.blade.php ENDPATH**/ ?>