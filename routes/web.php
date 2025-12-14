<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LogViewerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Beneficiary Routes
    Route::resource('beneficiaries', BeneficiaryController::class);

    // Distribution Routes
    Route::resource('distributions', DistributionController::class);
    Route::post('distributions/{distribution}/cancel', [DistributionController::class, 'cancel'])
        ->name('distributions.cancel');

    /*
    |--------------------------------------------------------------------------
    | Admin-only Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['admin'])->group(function () {

        // User Management
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])
            ->name('users.reset-password');

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Item Management (Admin: Create, Edit, Delete)
        Route::get('items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('items', [ItemController::class, 'store'])->name('items.store');
        Route::get('items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        // System Logs
        Route::get('/logs', [LogViewerController::class, 'index'])->name('logs.index');
        Route::get('/logs/download', [LogViewerController::class, 'download'])->name('logs.download');
        Route::delete('/logs/clear', [LogViewerController::class, 'clear'])->name('logs.clear');
    });

    // Item Routes (Index and Show - accessible to all authenticated users)
    // IMPORTANT: These must come AFTER the specific routes above
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::get('items/{item}', [ItemController::class, 'show'])->name('items.show');

    // PWA Routes
Route::get('/offline', function () {
    return view('offline');
});

Route::get('/manifest.json', function () {
    return response()->json([
        'name' => 'Food Pantry Tracker',
        'short_name' => 'FoodTrack',
        'description' => 'Track food distributions',
        'start_url' => '/',
        'display' => 'standalone',
        'background_color' => '#1f2937',
        'theme_color' => '#3b82f6',
        'icons' => [
            [
                'src' => '/images/icon-192x192.png',
                'sizes' => '192x192',
                'type' => 'image/png'
            ],
            [
                'src' => '/images/icon-512x512.png',
                'sizes' => '512x512',
                'type' => 'image/png'
            ]
        ]
    ]);
});
});

require __DIR__.'/auth.php';