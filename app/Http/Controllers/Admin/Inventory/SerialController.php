<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Batch;
use App\Models\Inventory\Product;
use App\Models\Inventory\SerialNumber;
use App\Models\Inventory\Warehouse;
use App\Services\SerialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class SerialController extends Controller
{
    public function __construct(protected SerialService $serialService) {}

    public function index(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        $serials = SerialNumber::with(['product.primary_image', 'batch', 'warehouse'])
            ->when($request->product_id, fn ($q, $v) => $q->forProduct($v))
            ->when($request->warehouse_id, fn ($q, $v) => $q->inWarehouse($v))
            ->when($request->batch_id, fn ($q, $v) => $q->inBatch($v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->search, fn ($q, $v) => $q->where('serial_number', 'like', "%{$v}%"))
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        return Inertia::render('Admin/Inventory/Serials/Index', [
            'serials' => $serials,
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'warehouses' => Warehouse::active()->get(['id', 'name']),
            'statuses' => SerialNumber::STATUSES,
            'filters' => $request->only(['product_id', 'warehouse_id', 'batch_id', 'status', 'search']),
        ]);
    }

    public function create()
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        return Inertia::render('Admin/Inventory/Serials/Create', [
            'products' => Product::active()->get(['id', 'name', 'sku']),
            'warehouses' => Warehouse::active()->get(['id', 'name']),
            'batches' => Batch::active()->with('product')->get(['id', 'batch_number', 'product_id']),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'batch_id' => 'nullable|exists:batches,id',
            'serial_numbers' => 'required|array|min:1',
            'serial_numbers.*' => 'required|string|max:100',
        ]);

        // Check for duplicates
        $existingSerials = SerialNumber::where('product_id', $validated['product_id'])
            ->whereIn('serial_number', $validated['serial_numbers'])
            ->pluck('serial_number')
            ->toArray();

        if (count($existingSerials) > 0) {
            return back()->withErrors([
                'serial_numbers' => 'The following serial numbers already exist: '.implode(', ', $existingSerials),
            ]);
        }

        $this->serialService->createSerials(
            $validated['product_id'],
            $validated['warehouse_id'],
            $validated['serial_numbers'],
            $validated['batch_id'] ?? null
        );

        return to_route('admin.inventory.serials.index')
            ->with('success', count($validated['serial_numbers']).' serial numbers created successfully.');
    }

    public function show(SerialNumber $serial)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        return Inertia::render('Admin/Inventory/Serials/Show', [
            'serial' => $serial->load(['product', 'batch', 'warehouse']),
            'movements' => $this->serialService->getSerialHistory($serial->id),
        ]);
    }

    public function lookup(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        $serial = null;
        if ($request->serial_number) {
            $serial = $this->serialService->findBySerialNumber($request->serial_number);
        }

        return Inertia::render('Admin/Inventory/Serials/Lookup', [
            'serial' => $serial,
            'searchTerm' => $request->serial_number,
        ]);
    }

    public function markDamaged(SerialNumber $serial, Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        $this->serialService->markDamaged($serial, $request->input('notes'));

        return back()->with('success', 'Serial marked as damaged.');
    }

    public function markLost(SerialNumber $serial, Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        $this->serialService->markLost($serial, $request->input('notes'));

        return back()->with('success', 'Serial marked as lost.');
    }

    public function transfer(SerialNumber $serial, Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SERIALS_VIEW);

        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id|different:'.$serial->warehouse_id,
            'notes' => 'nullable|string|max:500',
        ]);

        $this->serialService->transfer($serial, $validated['warehouse_id'], $validated['notes'] ?? null);

        return back()->with('success', 'Serial transferred successfully.');
    }
}
