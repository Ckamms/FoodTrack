

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md mb-6 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">System Logs</h1>
                    <p class="text-gray-600 mt-1">Real-time application error and exception tracking</p>
                </div>
                <div class="flex gap-2 mt-4 sm:mt-0">
                    <a href="<?php echo e(route('logs.download')); ?>" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        📥 Download
                    </a>
                    <form action="<?php echo e(route('logs.clear')); ?>" method="POST" 
                          onsubmit="return confirm('Are you sure you want to clear all logs?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                            🗑️ Clear Logs
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Log Display -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Recent Logs (Latest 200 entries)</h2>
                <div class="flex gap-2 text-xs">
                    <span class="px-2 py-1 bg-red-500 text-white rounded">ERROR</span>
                    <span class="px-2 py-1 bg-yellow-500 text-white rounded">WARNING</span>
                    <span class="px-2 py-1 bg-blue-500 text-white rounded">INFO</span>
                </div>
            </div>

            <?php if(isset($message)): ?>
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg"><?php echo e($message); ?></p>
                </div>
            <?php elseif(empty($logs)): ?>
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No logs available.</p>
                </div>
            <?php else: ?>
                <div class="bg-gray-900 rounded-lg p-4 overflow-x-auto" style="max-height: 70vh; overflow-y: auto;">
                    <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty(trim($log))): ?>
                            <div class="mb-1 hover:bg-gray-800 p-1 rounded transition">
                                <pre class="text-xs font-mono whitespace-pre-wrap break-all 
                                    <?php if(str_contains($log, 'ERROR') || str_contains($log, 'error')): ?> text-red-400
                                    <?php elseif(str_contains($log, 'WARNING') || str_contains($log, 'warning')): ?> text-yellow-400
                                    <?php elseif(str_contains($log, 'INFO') || str_contains($log, 'info')): ?> text-blue-400
                                    <?php else: ?> text-green-400
                                    <?php endif; ?>"><?php echo e($log); ?></pre>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-4 text-center text-sm text-gray-600">
                    Displaying <?php echo e(count(array_filter($logs, fn($log) => !empty(trim($log))))); ?> log entries
                </div>
            <?php endif; ?>
        </div>

        <!-- Legend -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Log Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="font-semibold text-red-600">ERROR:</span>
                    <p class="text-gray-600">Critical errors that need immediate attention</p>
                </div>
                <div>
                    <span class="font-semibold text-yellow-600">WARNING:</span>
                    <p class="text-gray-600">Warning messages and validation failures</p>
                </div>
                <div>
                    <span class="font-semibold text-blue-600">INFO:</span>
                    <p class="text-gray-600">General information and successful operations</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/logs/index.blade.php ENDPATH**/ ?>