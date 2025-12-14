<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'FoodTrack')); ?></title>
    
    <!-- PWA Meta Tags -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="FoodTrack">
    <meta name="theme-color" content="#3b82f6">
    <meta name="description" content="Food Pantry Tracker - Track food distributions to beneficiaries">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon" sizes="152x152" href="/images/152.png">
    <link rel="apple-touch-icon" sizes="192x192" href="/images/192.png">

    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="192x192" href="/images/192.png">

    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <style>
        /* Toast Animation */
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .toast-enter {
            animation: slideInRight 0.3s ease-out forwards;
        }
        
        .toast-exit {
            animation: slideOutRight 0.3s ease-out forwards;
        }

        /* ===================================== */
        /* MOBILE OPTIMIZATION STYLES */
        /* ===================================== */
        
        /* Prevent text size adjustment on mobile */
        * {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Prevent horizontal scroll */
        body {
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Better touch targets for mobile (iOS standard: 44x44px) */
        button, a, input, select, textarea {
            min-height: 44px;
            touch-action: manipulation;
        }
        
        /* Mobile-friendly input styling - Prevents iOS zoom */
        input, select, textarea {
            font-size: 16px !important;
        }
        
        /* Optimize tap highlighting */
        * {
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0.1);
        }
        
        /* Better mobile scrolling */
        .overflow-scroll, .overflow-auto {
            -webkit-overflow-scrolling: touch;
        }
        
        /* Safe area for iOS notch/home indicator */
        @supports (padding: max(0px)) {
            body {
                padding-left: env(safe-area-inset-left);
                padding-right: env(safe-area-inset-right);
            }
            
            .safe-bottom {
                padding-bottom: max(1rem, env(safe-area-inset-bottom));
            }
        }
        
        /* Mobile-specific table improvements */
        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }
            
            /* Make tables scrollable on mobile */
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            /* Improve form spacing on mobile */
            .form-group {
                margin-bottom: 1rem;
            }
            
            /* Better button spacing on mobile */
            .btn-group {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn-group > * {
                width: 100%;
            }
        }
        
        /* Landscape orientation adjustments */
        @media (max-width: 768px) and (orientation: landscape) {
            body {
                font-size: 14px;
            }
        }
        
        /* Fix for modals on mobile */
        .modal {
            max-height: 90vh;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Improve select dropdown on mobile */
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 12px;
            padding-right: 2.5rem;
        }
        
        /* Toast positioning for mobile */
        @media (max-width: 640px) {
            #toast-container {
                top: 0.5rem;
                right: 0.5rem;
                left: 0.5rem;
                max-width: none;
            }
        }
        
        /* PWA Install Button */
        #installBtn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            z-index: 40;
            display: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 640px) {
            #installBtn {
                bottom: 100px;
                right: 10px;
                left: 10px;
                width: auto;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 flex flex-col min-h-screen">
    <?php if(auth()->check()): ?>
        <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <main class="flex-grow pb-20 md:pb-0">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- PWA Install Button -->
    <button id="installBtn" 
            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium shadow-lg flex items-center gap-2 transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Install App
    </button>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2 max-w-sm w-full px-4 sm:px-0">
        
        <!-- Success Toast -->
        <?php if(session('success')): ?>
        <div id="success-toast" 
             class="toast-enter flex items-start w-full p-4 text-gray-500 bg-white rounded-lg shadow-lg border-l-4 border-green-500"
             role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-green-500 bg-green-100 rounded-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-semibold text-gray-900">Success!</p>
                <p class="text-sm text-gray-600 mt-1"><?php echo e(session('success')); ?></p>
            </div>
            <button type="button" 
                    onclick="closeToast('success-toast')"
                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 items-center justify-center">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
        <?php endif; ?>

        <!-- Error Toast -->
        <?php if(session('error')): ?>
        <div id="error-toast" 
             class="toast-enter flex items-start w-full p-4 text-gray-500 bg-white rounded-lg shadow-lg border-l-4 border-red-500"
             role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-red-500 bg-red-100 rounded-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-semibold text-gray-900">Error!</p>
                <p class="text-sm text-gray-600 mt-1"><?php echo e(session('error')); ?></p>
            </div>
            <button type="button" 
                    onclick="closeToast('error-toast')"
                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 items-center justify-center">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
        <?php endif; ?>

        <!-- Warning Toast -->
        <?php if(session('warning')): ?>
        <div id="warning-toast" 
             class="toast-enter flex items-start w-full p-4 text-gray-500 bg-white rounded-lg shadow-lg border-l-4 border-yellow-500"
             role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-yellow-500 bg-yellow-100 rounded-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-semibold text-gray-900">Warning!</p>
                <p class="text-sm text-gray-600 mt-1"><?php echo e(session('warning')); ?></p>
            </div>
            <button type="button" 
                    onclick="closeToast('warning-toast')"
                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 items-center justify-center">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
        <?php endif; ?>

        <!-- Validation Errors Toast -->
        <?php if($errors->any()): ?>
        <div id="validation-toast" 
             class="toast-enter flex items-start w-full p-4 text-gray-500 bg-white rounded-lg shadow-lg border-l-4 border-red-500"
             role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-red-500 bg-red-100 rounded-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm font-semibold text-gray-900">Validation Error!</p>
                <ul class="mt-1 text-sm text-gray-600 list-disc list-inside space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <button type="button" 
                    onclick="closeToast('validation-toast')"
                    class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 items-center justify-center">
                <span class="sr-only">Close</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // ========================================
        // PWA Service Worker Registration
        // ========================================
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then((registration) => {
                        console.log('✅ Service Worker registered:', registration.scope);
                    })
                    .catch((error) => {
                        console.log('❌ Service Worker registration failed:', error);
                    });
            });
        }

        // ========================================
        // PWA Install Prompt
        // ========================================
        let deferredPrompt;
        const installBtn = document.getElementById('installBtn');

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            
            // Show install button
            if (installBtn) {
                installBtn.style.display = 'flex';
            }
        });

        if (installBtn) {
            installBtn.addEventListener('click', async () => {
                if (!deferredPrompt) {
                    return;
                }
                
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                
                console.log(`User response: ${outcome}`);
                
                if (outcome === 'accepted') {
                    console.log('✅ User accepted the install prompt');
                    installBtn.style.display = 'none';
                }
                
                deferredPrompt = null;
            });
        }

        // Hide install button if already installed
        window.addEventListener('appinstalled', () => {
            console.log('✅ PWA installed successfully');
            if (installBtn) {
                installBtn.style.display = 'none';
            }
            deferredPrompt = null;
        });

        // ========================================
        // Toast Notifications
        // ========================================
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('[id$="-toast"]');
            toasts.forEach(toast => {
                setTimeout(() => {
                    closeToast(toast.id);
                }, 5000);
            });

            // Show login welcome message - ONLY ONCE PER LOGIN SESSION
            <?php if(session('show_welcome')): ?>
            showLoginWelcome();
            <?php endif; ?>

            // Mobile-specific optimizations
            if (isMobile()) {
                // Prevent double-tap zoom on buttons
                document.querySelectorAll('button, a').forEach(el => {
                    el.addEventListener('touchend', function(e) {
                        e.preventDefault();
                        this.click();
                    }, { passive: false });
                });

                // Add visual feedback for touch
                document.addEventListener('touchstart', function() {}, { passive: true });
            }
        });

        // Close toast function
        function closeToast(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }

        // Show login welcome message
        function showLoginWelcome() {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const userName = "<?php echo e(auth()->user()->name ?? 'User'); ?>";
            const toast = document.createElement('div');
            toast.id = 'login-welcome-toast';
            toast.className = 'toast-enter flex items-start w-full p-4 text-gray-500 bg-white rounded-lg shadow-lg border-l-4 border-green-500';
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-green-500 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-semibold text-gray-900">Welcome Back!</p>
                    <p class="text-sm text-gray-600 mt-1">Hello ${userName}, you have successfully logged in.</p>
                </div>
                <button type="button" 
                        onclick="closeToast('login-welcome-toast')"
                        class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex h-8 w-8 items-center justify-center">
                    <span class="sr-only">Close</span>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            `;
            
            container.appendChild(toast);
            
            // Auto-dismiss after 5 seconds
            setTimeout(() => closeToast('login-welcome-toast'), 5000);
        }

        // Mobile detection helper
        function isMobile() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }

        // Prevent iOS bounce scrolling on body (optional)
        document.body.addEventListener('touchmove', function(e) {
            if (e.target === document.body) {
                e.preventDefault();
            }
        }, { passive: false });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/layouts/app.blade.php ENDPATH**/ ?>