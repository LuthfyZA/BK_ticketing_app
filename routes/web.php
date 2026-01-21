<?php
use App\http\Controllers\Admin\EventController;
use App\http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\http\Controllers\Admin\HistoriesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\User\EventController as UserEventController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\Admin\PaymentTypeController;
use App\Http\Controllers\User\CheckoutController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/events/{event}', [UserEventController::class, 'show'])->name('events.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Event Management
        Route::resource('events', EventController::class);

        // Tiket Management 
        Route::resource('tickets', TiketController::class);

        // Histories
        Route::get('/histories', [HistoriesController::class, 'index'])->name('histories.index');
        Route::get('/histories/{id}', [HistoriesController::class, 'show'])->name('histories.show');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

        Route::middleware('auth')->group(function () {
            Route::post('/checkout', [OrderController::class, 'store'])
                ->name('checkout.store');

            Route::get('/my-orders', [OrderController::class, 'index'])
                ->name('orders.index');

            Route::middleware('auth')->group(function () {
                Route::post('/checkout', [CheckoutController::class, 'store'])
                    ->name('checkout.store');
            });
        });


        // ✅ STEP 4 — Payment Type Management (DITAMBAHKAN SAJA)
        Route::resource('payment-types', PaymentTypeController::class);
    });
});

require __DIR__ . '/auth.php';
