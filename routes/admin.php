<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'storeLogin']);
    Route::post('logout', [AuthController::class, 'storeLogout'])->name('logout');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'storeRegister']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/report', [DashboardController::class, 'generateReport'])->name('dashboard.report');

    Route::resource('users', UserController::class);
    Route::patch('users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');

    Route::get('/branding', [BrandingController::class, 'index'])->name('branding.index');
    Route::put('/branding/{brand}', [BrandingController::class, 'update'])->name('branding.update');

    Route::resource('roles', RoleController::class);

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');
    Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity_logs.show');

    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/business/branding', [App\Http\Controllers\Admin\BusinessSettingController::class, 'index'])->name('business.branding');
    Route::post('/business/branding', [App\Http\Controllers\Admin\BusinessSettingController::class, 'update'])->name('business.update');

    Route::get('/business/legal', [App\Http\Controllers\Admin\LegalController::class, 'index'])->name('legal.index');
    Route::post('/business/legal', [App\Http\Controllers\Admin\LegalController::class, 'update'])->name('legal.update');

    Route::get('/business/settings', [App\Http\Controllers\Admin\BusinessLogicController::class, 'index'])->name('business.settings.index');
    Route::post('/business/settings', [App\Http\Controllers\Admin\BusinessLogicController::class, 'update'])->name('business.settings.update');

    // Notifications
    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/recent', [App\Http\Controllers\Admin\NotificationController::class, 'recent'])->name('notifications.recent');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');
    Route::delete('/notifications/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Inventory Management
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::resource('categories', App\Http\Controllers\Admin\Inventory\CategoryController::class)->except(['show']);
        Route::resource('units', App\Http\Controllers\Admin\Inventory\UnitController::class)->except(['show']);
        Route::resource('tax-configs', App\Http\Controllers\Admin\Inventory\TaxConfigController::class)->except(['show']);
        Route::resource('products', App\Http\Controllers\Admin\Inventory\ProductController::class);
        Route::delete('products/images/{image}', [App\Http\Controllers\Admin\Inventory\ProductController::class, 'deleteImage'])->name('products.images.destroy');
        Route::post('products/{product}/images/{image}/primary', [App\Http\Controllers\Admin\Inventory\ProductController::class, 'setPrimaryImage'])->name('products.images.primary');
        Route::resource('warehouses', App\Http\Controllers\Admin\Inventory\WarehouseController::class);
        Route::post('warehouses/{warehouse}/default', [App\Http\Controllers\Admin\Inventory\WarehouseController::class, 'setDefault'])->name('warehouses.default');

        // Phase 2: Stock Management
        Route::get('stock', [App\Http\Controllers\Admin\Inventory\StockController::class, 'index'])->name('stock.index');
        Route::get('stock/low-stock', [App\Http\Controllers\Admin\Inventory\StockController::class, 'lowStock'])->name('stock.low-stock');
        Route::get('stock/movements', [App\Http\Controllers\Admin\Inventory\StockController::class, 'movements'])->name('stock.movements');
        Route::get('stock/{product}', [App\Http\Controllers\Admin\Inventory\StockController::class, 'show'])->name('stock.show');

        Route::resource('adjustments', App\Http\Controllers\Admin\Inventory\StockAdjustmentController::class)->except(['edit', 'update']);
        Route::post('adjustments/{adjustment}/approve', [App\Http\Controllers\Admin\Inventory\StockAdjustmentController::class, 'approve'])->name('adjustments.approve');
        Route::post('adjustments/{adjustment}/reject', [App\Http\Controllers\Admin\Inventory\StockAdjustmentController::class, 'reject'])->name('adjustments.reject');

        Route::resource('opening-stock', App\Http\Controllers\Admin\Inventory\OpeningStockController::class)->except(['edit', 'update']);

        // Phase 3: Batch & Serial Tracking
        Route::resource('batches', App\Http\Controllers\Admin\Inventory\BatchController::class)->except(['edit', 'update']);
        Route::get('batches-expiring', [App\Http\Controllers\Admin\Inventory\BatchController::class, 'expiring'])->name('batches.expiring');
        Route::post('batches/{batch}/quarantine', [App\Http\Controllers\Admin\Inventory\BatchController::class, 'quarantine'])->name('batches.quarantine');

        Route::resource('serials', App\Http\Controllers\Admin\Inventory\SerialController::class)->except(['edit', 'update']);
        Route::get('serials-lookup', [App\Http\Controllers\Admin\Inventory\SerialController::class, 'lookup'])->name('serials.lookup');
        Route::post('serials/{serial}/mark-damaged', [App\Http\Controllers\Admin\Inventory\SerialController::class, 'markDamaged'])->name('serials.mark-damaged');
        Route::post('serials/{serial}/mark-lost', [App\Http\Controllers\Admin\Inventory\SerialController::class, 'markLost'])->name('serials.mark-lost');
        Route::post('serials/{serial}/transfer', [App\Http\Controllers\Admin\Inventory\SerialController::class, 'transfer'])->name('serials.transfer');

        // Phase 6: Transfers
        Route::resource('transfers', App\Http\Controllers\Admin\Inventory\StockTransferController::class);
        Route::post('transfers/{transfer}/approve', [App\Http\Controllers\Admin\Inventory\StockTransferController::class, 'approve'])->name('transfers.approve');
        Route::post('transfers/{transfer}/ship', [App\Http\Controllers\Admin\Inventory\StockTransferController::class, 'ship'])->name('transfers.ship');
        Route::post('transfers/{transfer}/receive', [App\Http\Controllers\Admin\Inventory\StockTransferController::class, 'receive'])->name('transfers.receive');
        Route::post('transfers/{transfer}/cancel', [App\Http\Controllers\Admin\Inventory\StockTransferController::class, 'cancel'])->name('transfers.cancel');

        // Phase 6: Reports
        Route::get('reports/stock-status', [App\Http\Controllers\Admin\Inventory\InventoryReportController::class, 'stockStatus'])->name('reports.stock-status');
        Route::get('reports/stock-movements', [App\Http\Controllers\Admin\Inventory\InventoryReportController::class, 'stockMovements'])->name('reports.stock-movements');
        Route::get('reports/expiry', [App\Http\Controllers\Admin\Inventory\InventoryReportController::class, 'expiryReport'])->name('reports.expiry');
        Route::get('reports/low-stock', [App\Http\Controllers\Admin\Inventory\InventoryReportController::class, 'lowStockReport'])->name('reports.low-stock');
    });

    // Phase 4: Purchase & Supplier Management
    Route::prefix('purchase')->name('purchase.')->group(function () {
        Route::resource('suppliers', App\Http\Controllers\Admin\Purchase\SupplierController::class);

        Route::resource('orders', App\Http\Controllers\Admin\Purchase\PurchaseOrderController::class);
        Route::post('orders/{order}/submit', [App\Http\Controllers\Admin\Purchase\PurchaseOrderController::class, 'submit'])->name('orders.submit');
        Route::post('orders/{order}/approve', [App\Http\Controllers\Admin\Purchase\PurchaseOrderController::class, 'approve'])->name('orders.approve');
        Route::post('orders/{order}/cancel', [App\Http\Controllers\Admin\Purchase\PurchaseOrderController::class, 'cancel'])->name('orders.cancel');

        Route::resource('receives', App\Http\Controllers\Admin\Purchase\PurchaseReceiveController::class)
            ->parameters(['receives' => 'receive'])
            ->except(['edit', 'update', 'destroy']);
    });

    // Phase 5: Sales & Customer Management
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::resource('customers', App\Http\Controllers\Admin\Sales\CustomerController::class);

        Route::resource('orders', App\Http\Controllers\Admin\Sales\SalesOrderController::class);
        Route::post('orders/{order}/confirm', [App\Http\Controllers\Admin\Sales\SalesOrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('orders/{order}/process', [App\Http\Controllers\Admin\Sales\SalesOrderController::class, 'process'])->name('orders.process');
        Route::post('orders/{order}/deliver', [App\Http\Controllers\Admin\Sales\SalesOrderController::class, 'deliver'])->name('orders.deliver');
        Route::post('orders/{order}/payment', [App\Http\Controllers\Admin\Sales\SalesOrderController::class, 'payment'])->name('orders.payment');
        Route::post('orders/{order}/cancel', [App\Http\Controllers\Admin\Sales\SalesOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('orders/{order}/invoice', [App\Http\Controllers\Admin\Sales\SalesOrderController::class, 'invoice'])->name('orders.invoice');

        Route::resource('invoices', App\Http\Controllers\Admin\Sales\SalesInvoiceController::class)->only(['index', 'show']);
    });

});
