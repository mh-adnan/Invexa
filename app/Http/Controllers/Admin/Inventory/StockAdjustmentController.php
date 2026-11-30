<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreAdjustmentRequest;
use App\Models\Inventory\Product;
use App\Models\Inventory\StockAdjustment;
use App\Models\Inventory\Warehouse;
use App\Services\StockService;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class StockAdjustmentController extends Controller
{
    public function __construct(protected StockService $stockService) {}

    public function index()
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        $adjustments = StockAdjustment::with(['product.primary_image', 'warehouse', 'createdBy', 'approvedBy'])
            ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                $query->whereIn('warehouse_id', auth()->user()->managedWarehouses()->pluck('id'));
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        return Inertia::render('Admin/Inventory/Adjustments/Index', [
            'adjustments' => $adjustments,
        ]);
    }

    public function create()
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        return Inertia::render('Admin/Inventory/Adjustments/Create', [
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'warehouses' => Warehouse::active()
                ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                    $query->whereIn('id', auth()->user()->managedWarehouses()->pluck('id'));
                })
                ->get(['id', 'name']),
            'reasons' => StockAdjustment::REASONS,
        ]);
    }

    public function store(StoreAdjustmentRequest $request)
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        abort_unless(auth()->user()->isManagerOf($request->warehouse_id), 403, 'You are not authorized to adjust stock for this warehouse.');

        $adjustment = StockAdjustment::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        return to_route('admin.inventory.adjustments.index')
            ->with('success', 'Stock adjustment created successfully.');
    }

    public function show(StockAdjustment $adjustment)
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        return Inertia::render('Admin/Inventory/Adjustments/Show', [
            'adjustment' => $adjustment->load(['product', 'warehouse', 'createdBy', 'approvedBy']),
        ]);
    }

    public function approve(StockAdjustment $adjustment)
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        if (! $adjustment->is_pending) {
            return back()->with('error', 'This adjustment has already been processed.');
        }

        abort_unless(auth()->user()->isManagerOf($adjustment->warehouse_id), 403, 'You are not authorized to approve adjustments for this warehouse.');

        $adjustment->update([
            'status' => StockAdjustment::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $this->stockService->processAdjustment($adjustment);

        return back()->with('success', 'Stock adjustment approved and processed.');
    }

    public function reject(StockAdjustment $adjustment)
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        if (! $adjustment->is_pending) {
            return back()->with('error', 'This adjustment has already been processed.');
        }

        abort_unless(auth()->user()->isManagerOf($adjustment->warehouse_id), 403, 'You are not authorized to reject adjustments for this warehouse.');

        $adjustment->update([
            'status' => StockAdjustment::STATUS_REJECTED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Stock adjustment rejected.');
    }

    public function destroy(StockAdjustment $adjustment)
    {
        Gate::authorize(\App\Constants\Permissions::ADJUSTMENTS_VIEW);

        if ($adjustment->is_approved) {
            return back()->with('error', 'Cannot delete an approved adjustment.');
        }

        $adjustment->delete();

        return to_route('admin.inventory.adjustments.index')
            ->with('success', 'Stock adjustment deleted successfully.');
    }
}
