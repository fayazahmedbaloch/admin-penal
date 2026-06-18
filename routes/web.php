<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductionQueueController;
use App\Http\Controllers\Admin\DesignController;
use App\Http\Controllers\Admin\ProductTypeController;
use App\Http\Controllers\Admin\SmsTemplateController;
use App\Http\Controllers\Admin\SmsLogController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LabelController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // Admin Dashboard
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Orders
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/pending', [OrderController::class, 'pending'])->name('pending');
            Route::get('/in-production', [OrderController::class, 'inProduction'])->name('in-production');
            Route::get('/completed', [OrderController::class, 'completed'])->name('completed');
            Route::get('/picked-up', [OrderController::class, 'pickedUp'])->name('picked-up');
            Route::get('/today', [OrderController::class, 'today'])->name('today');
            Route::get('/create', [OrderController::class, 'create'])->name('create');
            Route::post('/', [OrderController::class, 'store'])->name('store');
            Route::get('/{order}', [OrderController::class, 'show'])->name('show');
            Route::get('/{order}/edit', [OrderController::class, 'edit'])->name('edit');
            Route::put('/{order}', [OrderController::class, 'update'])->name('update');
            Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
            Route::post('/{order}/start-production', [OrderController::class, 'startProduction'])->name('start-production');
            Route::post('/{order}/mark-completed', [OrderController::class, 'markCompleted'])->name('mark-completed');
            Route::post('/{order}/mark-picked-up', [OrderController::class, 'markPickedUp'])->name('mark-picked-up');
            Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
            Route::post('/{order}/send-sms', [OrderController::class, 'sendSms'])->name('send-sms');
        });

        // Labels
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/{order}/label', [LabelController::class, 'show'])->name('label');
            Route::get('/{order}/label/download', [LabelController::class, 'download'])->name('label.download');
        });

        // Production Queue
        Route::prefix('production-queue')->name('production-queue.')->group(function () {
            Route::get('/', [ProductionQueueController::class, 'index'])->name('index');
            Route::post('/{order}/start', [ProductionQueueController::class, 'start'])->name('start');
            Route::post('/{order}/complete', [ProductionQueueController::class, 'complete'])->name('complete');
            Route::post('/{order}/pick-up', [ProductionQueueController::class, 'pickUp'])->name('pick-up');
        });

        // Designs
        Route::resource('designs', DesignController::class);
        Route::post('designs/{design}/toggle-featured', [DesignController::class, 'toggleFeatured'])->name('designs.toggle-featured');
        Route::post('designs/{design}/toggle-active', [DesignController::class, 'toggleActive'])->name('designs.toggle-active');

        // Product Types
        Route::resource('product-types', ProductTypeController::class);
        Route::post('product-types/{productType}/toggle-active', [ProductTypeController::class, 'toggleActive'])->name('product-types.toggle-active');

        // Product Sizes
        Route::resource('product-sizes', App\Http\Controllers\Admin\ProductSizeController::class)->except(['show']);

        // Colors
        Route::resource('colors', App\Http\Controllers\Admin\ColorController::class)->except(['show']);

        // SMS
        Route::prefix('sms')->name('sms.')->group(function () {
            Route::prefix('templates')->name('templates.')->group(function () {
                Route::get('/', [SmsTemplateController::class, 'index'])->name('index');
                Route::get('/{template}/edit', [SmsTemplateController::class, 'edit'])->name('edit');
                Route::put('/{template}', [SmsTemplateController::class, 'update'])->name('update');
                Route::post('/{template}/toggle-active', [SmsTemplateController::class, 'toggleActive'])->name('toggle-active');
            });

            Route::prefix('logs')->name('logs.')->group(function () {
                Route::get('/', [SmsLogController::class, 'index'])->name('index');
                Route::get('/{log}', [SmsLogController::class, 'show'])->name('show');
            });
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/orders-by-day', [ReportController::class, 'ordersByDay'])->name('orders-by-day');
            Route::get('/orders-by-month', [ReportController::class, 'ordersByMonth'])->name('orders-by-month');
            Route::get('/popular-products', [ReportController::class, 'popularProducts'])->name('popular-products');
            Route::get('/popular-colors', [ReportController::class, 'popularColors'])->name('popular-colors');
            Route::get('/popular-designs', [ReportController::class, 'popularDesigns'])->name('popular-designs');
            Route::get('/average-completion-time', [ReportController::class, 'averageCompletionTime'])->name('average-completion-time');
            Route::get('/revenue-by-day', [ReportController::class, 'revenueByDay'])->name('revenue-by-day');
            Route::get('/revenue-by-month', [ReportController::class, 'revenueByMonth'])->name('revenue-by-month');
            Route::get('/repeat-customers', [ReportController::class, 'repeatCustomers'])->name('repeat-customers');
        });

        // Users
        Route::resource('users', UserController::class);

        // Profile
        Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        // Settings
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';

