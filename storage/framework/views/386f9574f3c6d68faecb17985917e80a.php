<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Food Pantry Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 text-center">
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <div class="bg-yellow-100 rounded-full p-6">
                    <svg class="w-16 h-16 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Error Code -->
            <h1 class="text-6xl md:text-7xl font-bold text-slate-800 mb-4">404</h1>

            <!-- Error Message -->
            <h2 class="text-2xl md:text-3xl font-semibold text-slate-700 mb-4">
                Page Not Found
            </h2>

            <p class="text-slate-600 text-lg mb-2">
                Oops! The page you're looking for doesn't exist.
            </p>
            
            <p class="text-slate-500 mb-8">
                <?php echo e($message ?? 'The page may have been moved, deleted, or the URL might be incorrect.'); ?>

            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button
                    onclick="window.history.back()"
                    class="flex items-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium rounded-lg transition-colors duration-200 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Go Back
                </button>
                
                <a href="<?php echo e(route('dashboard')); ?>"
                    class="flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Go to Dashboard
                </a>
            </div>

            <!-- Quick Links -->
            <div class="mt-8 pt-8 border-t border-slate-200">
                <p class="text-sm text-slate-600 mb-3">Quick Links:</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="<?php echo e(route('beneficiaries.index')); ?>" class="text-sm text-blue-600 hover:underline">
                        Beneficiaries
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="<?php echo e(route('distributions.index')); ?>" class="text-sm text-blue-600 hover:underline">
                        Distributions
                    </a>
                    <?php if(auth()->check() && auth()->user()->isAdmin()): ?>
                        <span class="text-slate-300">|</span>
                        <a href="<?php echo e(route('users.index')); ?>" class="text-sm text-blue-600 hover:underline">
                            User Management
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/errors/404.blade.php ENDPATH**/ ?>