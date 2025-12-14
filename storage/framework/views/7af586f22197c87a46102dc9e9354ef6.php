

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 py-4 md:py-6">
    <!-- Page Title -->
    <div class="bg-white rounded-lg shadow mb-4 md:mb-6 p-4 md:p-6">
        <h1 class="text-2xl md:text-3xl font-bold text-center text-gray-800">RECORD NEW DISTRIBUTION</h1>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-4 md:p-8">
        <form action="<?php echo e(route('distributions.store')); ?>" method="POST" id="distributionForm">
            <?php echo csrf_field(); ?>

            <!-- Distribution Details Section -->
            <div class="mb-6 md:mb-8">
                <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-4 md:mb-6">Distribution Details</h2>

                <!-- Select Beneficiary with Add New Button -->
                <div class="mb-4 md:mb-6">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-2">
                        <label class="block text-sm font-medium text-gray-700">Select Beneficiary *</label>
                        <a href="<?php echo e(route('beneficiaries.create')); ?>" 
                           target="_blank"
                           class="text-xs sm:text-sm bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 sm:py-1 rounded flex items-center justify-center gap-1 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add New Beneficiary
                        </a>
                    </div>
                    <select name="beneficiary_id" 
                            id="beneficiarySelect"
                            class="w-full border border-gray-300 rounded px-3 md:px-4 py-2 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500" 
                            required>
                        <option value="">Search or select beneficiary...</option>
                        <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($beneficiary->id); ?>">
                                <?php echo e($beneficiary->beneficiary_id); ?> - <?php echo e($beneficiary->full_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['beneficiary_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Distribution Date & Status Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-4 md:mb-6">
                    <!-- Distribution Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Distribution Date *</label>
                        <input type="date" 
                               name="distribution_date" 
                               value="<?php echo e(date('Y-m-d')); ?>"
                               class="w-full border border-gray-300 rounded px-3 md:px-4 py-2 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               required>
                        <?php $__errorArgs = ['distribution_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Distribution Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Distribution Status</label>
                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 pt-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="completed" checked class="hidden status-radio">
                                <span class="status-label px-4 py-2 border-2 border-green-500 bg-green-500 text-white rounded-lg text-sm font-medium transition-all hover:bg-green-600 hover:border-green-600">
                                    ✓ Completed
                                </span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="pending" class="hidden status-radio">
                                <span class="status-label px-4 py-2 border-2 border-gray-300 bg-white text-gray-700 rounded-lg text-sm font-medium transition-all hover:border-yellow-500">
                                    ⏱ Pending
                                </span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="status" value="cancelled" class="hidden status-radio">
                                <span class="status-label px-4 py-2 border-2 border-gray-300 bg-white text-gray-700 rounded-lg text-sm font-medium transition-all hover:border-red-500">
                                    ✕ Cancelled
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Items Distributed -->
                <div class="mb-4 md:mb-6">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-3">
                        <label class="block text-sm font-medium text-gray-700">Items Distributed *</label>
                        <button type="button" onclick="addItemRow()" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded text-sm whitespace-nowrap">
                            + Add Item
                        </button>
                    </div>

                    <div id="itemsContainer" class="space-y-3 md:space-y-4">
                        <!-- Item Row 1 -->
                        <div class="item-row p-3 md:p-4 bg-gray-50 rounded border" data-index="0">
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Item Name</label>
                                    <select name="items[0][item_id]" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
                                        <option value="">Select item...</option>
                                        <?php $__currentLoopData = $items->groupBy('category'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryItems): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <optgroup label="<?php echo e(ucwords(str_replace('_', ' ', $category))); ?>">
                                                <?php $__currentLoopData = $categoryItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </optgroup>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Quantity</label>
                                        <input type="number" 
                                               name="items[0][quantity]" 
                                               step="0.01" 
                                               min="0.01" 
                                               placeholder="0.00"
                                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                               required>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Unit</label>
                                        <select name="items[0][unit]" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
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
                                <button type="button" onclick="removeItemRow(this)" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">
                                    Remove Item
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php $__errorArgs = ['items'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Notes -->
                <div class="mb-4 md:mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes / Additional Information</label>
                    <textarea name="notes" 
                              rows="3" 
                              placeholder="Any special notes or additional information..."
                              class="w-full border border-gray-300 rounded px-3 md:px-4 py-2 text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="flex flex-col-reverse sm:flex-row justify-between gap-3">
                <a href="<?php echo e(route('distributions.index')); ?>" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded font-medium transition text-center">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded font-medium transition shadow hover:shadow-lg">
                    Record Distribution
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let itemRowCount = 1;

// Handle status button styling
document.addEventListener('DOMContentLoaded', function() {
    const statusRadios = document.querySelectorAll('.status-radio');
    statusRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Reset all labels
            document.querySelectorAll('.status-label').forEach(label => {
                label.classList.remove('bg-green-500', 'text-white', 'border-green-500', 'bg-yellow-500', 'border-yellow-500', 'bg-red-500', 'border-red-500');
                label.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            });
            
            // Style the selected label
            const selectedLabel = this.nextElementSibling;
            selectedLabel.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            
            if (this.value === 'completed') {
                selectedLabel.classList.add('bg-green-500', 'text-white', 'border-green-500');
            } else if (this.value === 'pending') {
                selectedLabel.classList.add('bg-yellow-500', 'text-white', 'border-yellow-500');
            } else if (this.value === 'cancelled') {
                selectedLabel.classList.add('bg-red-500', 'text-white', 'border-red-500');
            }
        });
    });
});

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'item-row p-3 md:p-4 bg-gray-50 rounded border';
    newRow.setAttribute('data-index', itemRowCount);
    newRow.innerHTML = `
        <div class="space-y-3">
            <div>
                <label class="block text-xs text-gray-600 mb-1">Item Name</label>
                <select name="items[${itemRowCount}][item_id]" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
                    <option value="">Select item...</option>
                    <?php $__currentLoopData = $items->groupBy('category'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryItems): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <optgroup label="<?php echo e(ucwords(str_replace('_', ' ', $category))); ?>">
                            <?php $__currentLoopData = $categoryItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </optgroup>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Quantity</label>
                    <input type="number" 
                           name="items[${itemRowCount}][quantity]" 
                           step="0.01" 
                           min="0.01" 
                           placeholder="0.00"
                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                           required>
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Unit</label>
                    <select name="items[${itemRowCount}][unit]" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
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
            <button type="button" onclick="removeItemRow(this)" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/distributions/create.blade.php ENDPATH**/ ?>