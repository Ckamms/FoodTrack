
<nav class="bg-gray-800 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo & Mobile Menu Button -->
            <div class="flex items-center justify-between w-full md:w-auto">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2">
                        <img src="<?php echo e(asset('images/foodtrack-logo.png')); ?>" 
                             alt="FoodTrack" 
                             class="h-8 w-8 sm:h-10 sm:w-10">
                        <span class="text-base sm:text-xl font-bold text-white">FOOD PANTRY TRACKER</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" 
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-gray-700 focus:outline-none">
                    <svg class="h-6 w-6" id="menuIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="h-6 w-6 hidden" id="closeIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex md:items-center md:space-x-8">
                <a href="<?php echo e(route('dashboard')); ?>" 
                   class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium <?php echo e(request()->routeIs('dashboard') ? 'text-white border-b-2 border-white' : ''); ?>">
                    Home
                </a>
                <a href="<?php echo e(route('beneficiaries.index')); ?>" 
                   class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium <?php echo e(request()->routeIs('beneficiaries.*') ? 'text-white border-b-2 border-white' : ''); ?>">
                    Beneficiaries
                </a>
                <a href="<?php echo e(route('distributions.index')); ?>" 
                   class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium <?php echo e(request()->routeIs('distributions.*') ? 'text-white border-b-2 border-white' : ''); ?>">
                    Distributions
                </a>
                <!-- Admin Only Links -->
                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('items.index')); ?>" 
                       class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium <?php echo e(request()->routeIs('items.*') ? 'text-white border-b-2 border-white' : ''); ?>">
                        Manage Categories
                    </a>
                    <a href="<?php echo e(route('logs.index')); ?>" 
                       class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium <?php echo e(request()->routeIs('logs.*') ? 'text-white border-b-2 border-white' : ''); ?>">
                        System Logs
                    </a>
                <?php endif; ?>
            </div>

            <!-- Desktop User Menu -->
            <div class="hidden md:flex md:items-center">
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center text-white hover:text-gray-300 focus:outline-none">
                        <span class="mr-2 text-sm"><?php echo e(auth()->user()->name); ?></span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                        <div class="px-4 py-2 text-xs text-gray-500 border-b">
                            <?php echo e(auth()->user()->name); ?><br>
                            <span class="text-gray-400 text-xs truncate block"><?php echo e(auth()->user()->email); ?></span>
                        </div>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        
                        
                        <a href="<?php echo e(route('users.index')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">User Management</a>
                        
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-gray-700">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="<?php echo e(route('dashboard')); ?>" 
               class="block px-3 py-2 rounded-md text-base font-medium text-white <?php echo e(request()->routeIs('dashboard') ? 'bg-gray-900' : 'hover:bg-gray-600'); ?>">
                Home
            </a>
            <a href="<?php echo e(route('beneficiaries.index')); ?>" 
               class="block px-3 py-2 rounded-md text-base font-medium text-white <?php echo e(request()->routeIs('beneficiaries.*') ? 'bg-gray-900' : 'hover:bg-gray-600'); ?>">
                Beneficiaries
            </a>
            <a href="<?php echo e(route('distributions.index')); ?>" 
               class="block px-3 py-2 rounded-md text-base font-medium text-white <?php echo e(request()->routeIs('distributions.*') ? 'bg-gray-900' : 'hover:bg-gray-600'); ?>">
                Distributions
            </a>
            <!-- Admin Only Links (Mobile) -->
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('items.index')); ?>" 
                   class="block px-3 py-2 rounded-md text-base font-medium text-white <?php echo e(request()->routeIs('items.*') ? 'bg-gray-900' : 'hover:bg-gray-600'); ?>">
                    Manage Categories
                </a>
                <a href="<?php echo e(route('logs.index')); ?>" 
                   class="block px-3 py-2 rounded-md text-base font-medium text-white <?php echo e(request()->routeIs('logs.*') ? 'bg-gray-900' : 'hover:bg-gray-600'); ?>">
                    System Logs
                </a>
            <?php endif; ?>
        </div>
        <div class="pt-4 pb-3 border-t border-gray-600">
            <div class="px-4 py-2">
                <div class="text-base font-medium text-white"><?php echo e(auth()->user()->name); ?></div>
                <div class="text-sm font-medium text-gray-400 truncate"><?php echo e(auth()->user()->email); ?></div>
            </div>
            <div class="mt-3 space-y-1">
                <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-base font-medium text-white hover:bg-gray-600">Profile</a>
                
                
                <a href="<?php echo e(route('users.index')); ?>" class="block px-4 py-2 text-base font-medium text-white hover:bg-gray-600">User Management</a>
                
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="block w-full text-left px-4 py-2 text-base font-medium text-white hover:bg-gray-600">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    const menuIcon = document.getElementById('menuIcon');
    const closeIcon = document.getElementById('closeIcon');
    
    menu.classList.toggle('hidden');
    menuIcon.classList.toggle('hidden');
    closeIcon.classList.toggle('hidden');
}

function toggleDropdown() {
    document.getElementById('userDropdown').classList.toggle('hidden');
}

window.addEventListener('click', function(e) {
    const dropdown = document.getElementById('userDropdown');
    if (!e.target.closest('button') && dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
    }
});
</script><?php /**PATH C:\xampp\htdocs\FoodTrack02\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>