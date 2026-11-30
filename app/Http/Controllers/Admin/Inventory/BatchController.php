<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Services\BatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class BatchController extends Controller
{
    public function __construct(protected BatchService $batchService) {}

    public function index(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        $batches = Batch::with(['product.primary_image', 'warehouse'])
            ->when($request->product_id, fn ($q, $v) => $q->forProduct($v))
            ->when($request->warehouse_id, fn ($q, $v) => $q->inWarehouse($v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->expiring, fn ($q) => $q->expiringSoon())
            ->when($request->search, fn ($q, $v) => $q->where('batch_number', 'like', "%{$v}%"))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Batches/Index', [
            'batches' => $batches,
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'warehouses' => Warehouse::active()->get(['id', 'name']),
            'filters' => $request->only(['product_id', 'warehouse_id', 'status', 'expiring', 'search']),
        ]);
    }

    public function create()
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        return Inertia::render('Admin/Inventory/Batches/Create', [
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'warehouses' => Warehouse::active()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'batch_number' => 'nullable|string|max:100',
            'quantity' => 'required|numeric|min:0.0001',
            'manufacturing_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:manufacturing_date',
            'cost_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $this->batchService->createBatch(
            $validated['product_id'],
            $validated['warehouse_id'],
            $validated['quantity'],
            $validated['batch_number'] ?? null,
            $validated['manufacturing_date'] ?? null,
            $validated['expiry_date'] ?? null,
            $validated['cost_price'] ?? null,
            $validated['notes'] ?? null
        );

        return to_route('admin.inventory.batches.index')
            ->with('success', 'Batch created successfully.');
    }

    public function show(Batch $batch)
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        return Inertia::render('Admin/Inventory/Batches/Show', [
            'batch' => $batch->load(['product', 'warehouse', 'serialNumbers']),
        ]);
    }

    public function expiring(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        $days = $request->input('days', 30);

        return Inertia::render('Admin/Inventory/Batches/Expiring', [
            'batches' => $this->batchService->getExpiringSoonBatches($days),
            'expiredBatches' => $this->batchService->getExpiredBatches(),
            'days' => $days,
        ]);
    }

    public function quarantine(Batch $batch, Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        $this->batchService->quarantineBatch($batch, $request->input('reason'));

        return back()->with('success', 'Batch quarantined successfully.');
    }

    public function destroy(Batch $batch)
    {
        Gate::authorize(\App\Constants\Permissions::BATCHES_VIEW);

        if ($batch->serialNumbers()->count() > 0) {
            return back()->with('error', 'Cannot delete batch with serial numbers.');
        }

        $batch->delete();

        return to_route('admin.inventory.batches.index')
            ->with('success', 'Batch deleted successfully.');
    }
}
