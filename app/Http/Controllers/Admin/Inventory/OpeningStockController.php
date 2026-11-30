<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreOpeningStockRequest;
use App\Models\Inventory\OpeningStock;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Services\StockService;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class OpeningStockController extends Controller
{
    public function __construct(protected StockService $stockService) {}

    public function index()
    {
        Gate::authorize(\App\Constants\Permissions::ACCESS_INVENTORY);

        $openingStocks = OpeningStock::with(['product', 'warehouse', 'createdBy'])
            ->orderByDesc('date')
            ->paginate(20);

        return Inertia::render('Admin/Inventory/OpeningStock/Index', [
            'openingStocks' => $openingStocks,
        ]);
    }

    public function create()
    {
        Gate::authorize(\App\Constants\Permissions::ACCESS_INVENTORY);

        return Inertia::render('Admin/Inventory/OpeningStock/Create', [
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'warehouses' => Warehouse::active()->get(['id', 'name']),
        ]);
    }

    public function store(StoreOpeningStockRequest $request)
    {
        Gate::authorize(\App\Constants\Permissions::ACCESS_INVENTORY);

        $openingStock = OpeningStock::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        $this->stockService->processOpeningStock($openingStock);

        return to_route('admin.inventory.opening-stock.index')
            ->with('success', 'Opening stock added successfully.');
    }

    public function show(OpeningStock $openingStock)
    {
        Gate::authorize(\App\Constants\Permissions::ACCESS_INVENTORY);

        return Inertia::render('Admin/Inventory/OpeningStock/Show', [
            'openingStock' => $openingStock->load(['product', 'warehouse', 'createdBy']),
        ]);
    }

    public function destroy(OpeningStock $openingStock)
    {
        Gate::authorize(\App\Constants\Permissions::ACCESS_INVENTORY);

        $openingStock->delete();

        return to_route('admin.inventory.opening-stock.index')
            ->with('success', 'Opening stock entry deleted.');
    }
}
