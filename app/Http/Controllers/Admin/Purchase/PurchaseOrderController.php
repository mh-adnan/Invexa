<?php

namespace App\Http\Controllers\Admin\Purchase;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Purchase\Supplier;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function __construct(protected PurchaseService $purchaseService) {}

    public function index(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        $orders = PurchaseOrder::with(['supplier', 'warehouse', 'createdBy'])
            ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                $query->whereIn('warehouse_id', auth()->user()->managedWarehouses()->pluck('id'));
            })
            ->when($request->supplier_id, fn ($q, $v) => $q->forSupplier($v))
            ->when($request->status, fn ($q, $v) => $q->ofStatus($v))
            ->when($request->search, fn ($q, $v) => $q->where('order_number', 'like', "%{$v}%"))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Purchase/Orders/Index', [
            'orders' => $orders,
            'suppliers' => Supplier::active()->get(['id', 'name', 'code']),
            'statuses' => PurchaseOrder::STATUSES,
            'filters' => $request->only(['supplier_id', 'status', 'search']),
        ]);
    }

    public function create()
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        return Inertia::render('Admin/Purchase/Orders/Create', [
            'suppliers' => Supplier::active()->get(['id', 'name', 'code']),
            'warehouses' => Warehouse::active()
                ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                    $query->whereIn('id', auth()->user()->managedWarehouses()->pluck('id'));
                })
                ->get(['id', 'name']),
            'products' => Product::active()->get(['id', 'name', 'sku', 'cost_price']),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        abort_unless(auth()->user()->isManagerOf($request->warehouse_id), 403, 'You are not authorized to create orders for this warehouse.');

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'expected_date' => 'nullable|date|after_or_equal:order_date',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'terms' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $this->purchaseService->createOrder($validated, $items);

        return to_route('admin.purchase.orders.index')
            ->with('success', 'Purchase order created successfully.');
    }

    public function show(PurchaseOrder $order)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        return Inertia::render('Admin/Purchase/Orders/Show', [
            'order' => $order->load(['supplier', 'warehouse', 'items.product', 'receives.items', 'createdBy', 'approvedBy']),
        ]);
    }

    public function edit(PurchaseOrder $order)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        if (! $order->is_editable) {
            return back()->with('error', 'Order cannot be edited.');
        }

        return Inertia::render('Admin/Purchase/Orders/Edit', [
            'order' => $order->load(['items.product']),
            'suppliers' => Supplier::active()->get(['id', 'name', 'code']),
            'warehouses' => Warehouse::active()
                ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                    $query->whereIn('id', auth()->user()->managedWarehouses()->pluck('id'));
                })
                ->get(['id', 'name']),
            'products' => Product::active()->get(['id', 'name', 'sku', 'cost_price']),
        ]);
    }

    public function update(Request $request, PurchaseOrder $order)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        abort_unless(auth()->user()->isManagerOf($request->warehouse_id), 403, 'You are not authorized to update orders for this warehouse.');

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'expected_date' => 'nullable|date|after_or_equal:order_date',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'terms' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0|max:100',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $this->purchaseService->updateOrder($order, $validated, $items);

        return to_route('admin.purchase.orders.show', $order)
            ->with('success', 'Purchase order updated.');
    }

    public function submit(PurchaseOrder $order)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        $this->purchaseService->submitForApproval($order);

        return back()->with('success', 'Order submitted for approval.');
    }

    public function approve(PurchaseOrder $order)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        $this->purchaseService->approve($order);

        return back()->with('success', 'Order approved.');
    }

    public function cancel(PurchaseOrder $order, Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        $this->purchaseService->cancel($order, $request->input('reason'));

        return back()->with('success', 'Order cancelled.');
    }

    public function destroy(PurchaseOrder $order)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_ORDERS_VIEW);

        if ($order->status !== PurchaseOrder::STATUS_DRAFT) {
            return back()->with('error', 'Only draft orders can be deleted.');
        }

        $order->delete();

        return to_route('admin.purchase.orders.index')
            ->with('success', 'Order deleted.');
    }
}
