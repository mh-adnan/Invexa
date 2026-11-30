<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Product;
use App\Models\Inventory\StockTransfer;
use App\Models\Inventory\Warehouse;
use App\Services\Inventory\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class StockTransferController extends Controller
{
    public function __construct(protected TransferService $transferService) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', StockTransfer::class);

        $filters = $request->only(['search', 'status', 'source_warehouse_id', 'destination_warehouse_id']);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        $transfers = StockTransfer::query()
            ->with(['sourceWarehouse', 'destinationWarehouse', 'creator'])
            ->when($managedIds, function ($q) use ($managedIds) {
                $q->where(function ($q) use ($managedIds) {
                    $q->whereIn('source_warehouse_id', $managedIds)
                        ->orWhereIn('destination_warehouse_id', $managedIds);
                });
            })
            ->when($request->search, function ($query, $search) {
                $query->where('transfer_number', 'like', "%{$search}%");
            })
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->source_warehouse_id, fn ($q, $id) => $q->where('source_warehouse_id', $id))
            ->when($request->destination_warehouse_id, fn ($q, $id) => $q->where('destination_warehouse_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(function ($transfer) {
                $transfer->can_edit = auth()->user()->can('update', $transfer);
                $transfer->can_delete = auth()->user()->can('delete', $transfer);

                return $transfer;
            });

        return Inertia::render('Admin/Inventory/Transfers/Index', [
            'transfers' => $transfers,
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'statuses' => StockTransfer::STATUSES,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        Gate::authorize('create', StockTransfer::class);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        return Inertia::render('Admin/Inventory/Transfers/Create', [
            'sourceWarehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'destinationWarehouses' => Warehouse::active()->select('id', 'name')->get(),
            'products' => Product::active()->select('id', 'name', 'sku')->get(), // Optimized selection?
            'transferNumber' => StockTransfer::generateTransferNumber(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', StockTransfer::class);

        $validated = $request->validate([
            'source_warehouse_id' => 'required|exists:warehouses,id',
            'destination_warehouse_id' => 'required|exists:warehouses,id|different:source_warehouse_id',
            'transfer_date' => 'required|date',
            'expected_arrival_date' => 'nullable|date|after_or_equal:transfer_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_id' => 'nullable|exists:batches,id', // Should validate batch belongs to product/source_warehouse?
            'items.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $this->transferService->createTransfer($validated, $items, auth()->id());

        return to_route('admin.inventory.transfers.index')
            ->with('success', 'Transfer created successfully.');
    }

    public function show(StockTransfer $transfer)
    {
        Gate::authorize('view', $transfer);

        $transfer->load(['sourceWarehouse', 'destinationWarehouse', 'items.product', 'items.batch', 'creator', 'approver']);

        return Inertia::render('Admin/Inventory/Transfers/Show', [
            'transfer' => $transfer,
            'can' => [
                'approve' => auth()->user()->can('approve', $transfer),
                'ship' => auth()->user()->can('ship', $transfer),
                'receive' => auth()->user()->can('receive', $transfer),
                'update' => auth()->user()->can('update', $transfer),
                'delete' => auth()->user()->can('delete', $transfer),
                'cancel' => auth()->user()->can('cancel', $transfer),
            ],
        ]);
    }

    public function edit(StockTransfer $transfer)
    {
        Gate::authorize('update', $transfer);

        if ($transfer->status !== StockTransfer::STATUS_DRAFT) {
            return back()->with('error', 'Only draft transfers can be edited.');
        }

        $transfer->load(['items']);

        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id');

        return Inertia::render('Admin/Inventory/Transfers/Edit', [
            'transfer' => $transfer,
            'sourceWarehouses' => Warehouse::active()->select('id', 'name')
                ->when($managedIds, fn ($q) => $q->whereIn('id', $managedIds))
                ->get(),
            'destinationWarehouses' => Warehouse::active()->select('id', 'name')->get(),
            'products' => Product::active()->select('id', 'name', 'sku')->get(),
        ]);
    }

    public function update(Request $request, StockTransfer $transfer)
    {
        Gate::authorize('update', $transfer);

        $validated = $request->validate([
            'source_warehouse_id' => 'required|exists:warehouses,id',
            'destination_warehouse_id' => 'required|exists:warehouses,id|different:source_warehouse_id',
            'transfer_date' => 'required|date',
            'expected_arrival_date' => 'nullable|date|after_or_equal:transfer_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.batch_id' => 'nullable|exists:batches,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $this->transferService->updateTransfer($transfer, $validated, $items);

        return to_route('admin.inventory.transfers.show', $transfer)
            ->with('success', 'Transfer updated successfully.');
    }

    public function approve(StockTransfer $transfer)
    {
        Gate::authorize('approve', $transfer);

        $this->transferService->approveTransfer($transfer, auth()->id());

        return back()->with('success', 'Transfer approved.');
    }

    public function ship(StockTransfer $transfer)
    {
        Gate::authorize('ship', $transfer);

        $this->transferService->shipTransfer($transfer);

        return back()->with('success', 'Transfer shipped.');
    }

    public function receive(Request $request, StockTransfer $transfer)
    {
        Gate::authorize('receive', $transfer);

        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:stock_transfer_items,id',
            'items.*.received_quantity' => 'required|numeric|min:0',
        ]);

        $this->transferService->receiveTransfer($transfer, $validated['items']);

        return back()->with('success', 'Transfer items received.');
    }

    public function cancel(StockTransfer $transfer)
    {
        Gate::authorize('cancel', $transfer);

        $this->transferService->cancelTransfer($transfer);

        return back()->with('success', 'Transfer cancelled.');
    }

    public function destroy(StockTransfer $transfer)
    {
        Gate::authorize('delete', $transfer);

        $this->transferService->deleteTransfer($transfer);

        return to_route('admin.inventory.transfers.index')
            ->with('success', 'Transfer deleted.');
    }
}
