<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use App\Models\Inventory\Stock;
use App\Models\Inventory\StockMovement;
use App\Models\Inventory\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class InventoryReportController extends Controller
{
    public function stockStatus(Request $request)
    {
        $filters = $request->only(['search', 'warehouse_id', 'category_id']);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $stocks = Stock::query()
            ->with(['product.category', 'warehouse'])
            ->when($managedIds, fn ($q) => $q->whereIn('warehouse_id', $managedIds))
            ->when($request->warehouse_id, fn ($q, $id) => $q->where('warehouse_id', $id))
            ->when($request->search, function ($q, $search) {
                $q->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, function ($q, $id) {
                $q->whereHas('product', fn ($q) => $q->where('category_id', $id));
            })
            ->paginate(20)
            ->withQueryString();

        // Calculate totals (could be heavy, maybe cache or simple aggregate)
        $totalValue = Stock::query()
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->when($managedIds, fn ($q) => $q->whereIn('stocks.warehouse_id', $managedIds))
            ->when($request->warehouse_id, fn ($q, $id) => $q->where('stocks.warehouse_id', $id))
            ->sum(DB::raw('stocks.quantity * products.cost_price'));

        return Inertia::render('Admin/Inventory/Reports/StockStatus', [
            'stocks' => $stocks,
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'categories' => \App\Models\Inventory\Category::select('id', 'name')->get(),
            'totalValue' => $totalValue,
            'filters' => $filters,
        ]);
    }

    public function stockMovements(Request $request)
    {
        $filters = $request->only(['search', 'type', 'start_date', 'end_date', 'warehouse_id']);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $movements = StockMovement::query()
            ->with(['product', 'warehouse', 'creator'])
            ->when($managedIds, fn ($q) => $q->whereIn('warehouse_id', $managedIds))
            ->when($request->warehouse_id, fn ($q, $id) => $q->where('warehouse_id', $id))
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->start_date, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->end_date, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->when($request->search, function ($q, $search) {
                $q->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Reports/StockMovements', [
            'movements' => $movements,
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'types' => ['in', 'out', 'adjustment', 'transfer_in', 'transfer_out', 'sale', 'return', 'purchase'], // Add all types used
            'filters' => $filters,
        ]);
    }

    public function expiryReport(Request $request)
    {
        $filters = $request->only(['search', 'warehouse_id', 'days']);
        $days = $request->input('days', 30);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $batches = Batch::query()
            ->with(['product', 'warehouse'])
            ->when($managedIds, fn ($q) => $q->whereIn('warehouse_id', $managedIds))
            ->when($request->warehouse_id, fn ($q, $id) => $q->where('warehouse_id', $id))
            ->when($request->search, function ($q, $search) {
                $q->where('batch_number', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            })
            ->whereNotNull('expiry_date')
           // Show expired AND expiring soon
            ->where('expiry_date', '<=', now()->addDays($days))
            ->where('quantity', '>', 0) // Only show batches with stock
            ->orderBy('expiry_date', 'asc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Reports/Expiry', [
            'batches' => $batches,
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'filters' => $filters,
        ]);
    }

    public function lowStockReport(Request $request)
    {
        $filters = $request->only(['search', 'warehouse_id', 'category_id']);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $products = Product::query()
            ->with(['category', 'stocks' => function ($q) use ($request, $managedIds) {
                $q->when($managedIds, fn ($sq) => $sq->whereIn('warehouse_id', $managedIds));
                $q->when($request->warehouse_id, fn ($sq) => $sq->where('warehouse_id', $request->warehouse_id));
            }])
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })
            // Filter products where total stock (or warehouse specific stock) is <= min_stock_level
            ->whereHas('stocks', function ($q) {
                $q->select(DB::raw('SUM(quantity) as total_qty'))
                    ->groupBy('product_id')
                    ->havingRaw('total_qty <= products.min_stock_level');
            })
            ->select('products.*')
            ->join('stocks', 'products.id', '=', 'stocks.product_id')
            ->when($managedIds, fn ($q) => $q->whereIn('stocks.warehouse_id', $managedIds))
            ->when($request->warehouse_id, fn ($q, $id) => $q->where('stocks.warehouse_id', $id))
            ->groupBy('products.id')
            ->havingRaw('SUM(stocks.quantity) <= MAX(products.min_stock_level)')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Reports/LowStock', [
            'products' => $products,
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'categories' => \App\Models\Inventory\Category::select('id', 'name')->get(),
            'filters' => $filters,
        ]);
    }
}
