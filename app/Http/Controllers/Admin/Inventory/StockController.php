<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\StockMovement;
use App\Models\Inventory\Warehouse;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class StockController extends Controller
{
    public function __construct(protected StockService $stockService) {}

    public function index(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::STOCK_VIEW);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $stocks = Stock::with(['product.primary_image', 'warehouse'])
            ->when($managedIds, fn ($q) => $q->whereIn('warehouse_id', $managedIds))
            ->when($request->warehouse_id, fn ($q, $v) => $q->where('warehouse_id', $v))
            ->when($request->search, fn ($q, $v) => $q->whereHas('product', fn ($q) => $q->where('name', 'like', "%{$v}%")->orWhere('sku', 'like', "%{$v}%")))
            ->when($request->low_stock, fn ($q) => $q->whereHas('product', fn ($q) => $q->whereColumn('stocks.quantity', '<=', 'products.min_stock_level')))
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Stock/Index', [
            'stocks' => $stocks,
            'warehouses' => Warehouse::active()
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(['id', 'name']),
            'filters' => $request->only(['search', 'warehouse_id', 'low_stock']),
        ]);
    }

    public function show(Product $product)
    {
        Gate::authorize(\App\Constants\Permissions::STOCK_VIEW);

        $stockSummary = $this->stockService->getProductStockSummary($product->id);

        $movements = StockMovement::with(['warehouse', 'createdBy'])
            ->forProduct($product->id)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        return Inertia::render('Admin/Inventory/Stock/Show', [
            'product' => $product->load(['category', 'unit']),
            'stockSummary' => $stockSummary,
            'movements' => $movements,
        ]);
    }

    public function movements(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::STOCK_VIEW);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $movements = StockMovement::with(['product.primary_image', 'warehouse', 'createdBy'])
            ->when($managedIds, fn ($q) => $q->whereIn('warehouse_id', $managedIds))
            ->when($request->product_id, fn ($q, $v) => $q->forProduct($v))
            ->when($request->warehouse_id, fn ($q, $v) => $q->inWarehouse($v))
            ->when($request->type, fn ($q, $v) => $q->ofType($v))
            ->when($request->date_from, fn ($q, $v) => $q->where('created_at', '>=', $v))
            ->when($request->date_to, fn ($q, $v) => $q->where('created_at', '<=', $v))
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Stock/Movements', [
            'movements' => $movements,
            'warehouses' => Warehouse::active()
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(['id', 'name']),
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'filters' => $request->only(['product_id', 'warehouse_id', 'type', 'date_from', 'date_to']),
        ]);
    }

    public function lowStock()
    {
        Gate::authorize(\App\Constants\Permissions::STOCK_VIEW);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $lowStockItems = Stock::with(['product.category', 'product.unit', 'warehouse'])
            ->when($managedIds, fn ($q) => $q->whereIn('warehouse_id', $managedIds))
            ->whereHas('product', function ($q) {
                $q->where('min_stock_level', '>', 0)
                    ->whereColumn('stocks.quantity', '<=', 'products.min_stock_level');
            })
            ->get();

        return Inertia::render('Admin/Inventory/Stock/LowStock', [
            'items' => $lowStockItems,
        ]);
    }
}
