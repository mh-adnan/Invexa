<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Constants\Permissions;
use App\Http\Controllers\Controller;
use App\Models\Inventory\Product;
use App\Models\Inventory\Warehouse;
use App\Models\Sales\Customer;
use App\Models\Sales\SalesOrder;
use App\Services\SalesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class SalesOrderController extends Controller
{
    public function __construct(protected SalesService $salesService) {}

    public function index(Request $request)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $filters = $request->only(['search', 'customer_id', 'status']);

        $orders = SalesOrder::query()
            ->with(['customer', 'warehouse', 'createdBy'])
            ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                $query->whereIn('warehouse_id', auth()->user()->managedWarehouses()->pluck('id'));
            })
            ->when($request->search, function ($query, $search) {
                $query->where('order_number', 'like', "%{$search}%");
            })
            ->when($request->customer_id, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Sales/Orders/Index', [
            'orders' => $orders,
            'customers' => Customer::select('id', 'name')->orderBy('name')->get(),
            'statuses' => SalesOrder::STATUSES,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        return Inertia::render('Admin/Sales/Orders/Create', [
            'customers' => Customer::active()->select('id', 'name', 'code', 'payment_terms', 'credit_limit')->get(),
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                    $query->whereIn('id', auth()->user()->managedWarehouses()->pluck('id'));
                })
                ->get(),
            'products' => Product::active()->select('id', 'name', 'sku', 'selling_price', 'tax_id')->get(),
            'orderNumber' => SalesOrder::generateOrderNumber(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        abort_unless(auth()->user()->isManagerOf($request->warehouse_id), 403, 'You are not authorized to create orders for this warehouse.');

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $this->salesService->createOrder($validated, $items, auth()->id());

        return to_route('admin.sales.orders.index')
            ->with('success', 'Sales order created successfully.');
    }

    public function show(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $order->load(['customer', 'warehouse', 'items.product', 'invoices', 'createdBy']);

        return Inertia::render('Admin/Sales/Orders/Show', [
            'order' => $order,
        ]);
    }

    public function edit(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        if ($order->status !== SalesOrder::STATUS_DRAFT) {
            return to_route('admin.sales.orders.show', $order)
                ->with('error', 'Only draft orders can be edited.');
        }

        $order->load(['items']);

        return Inertia::render('Admin/Sales/Orders/Edit', [
            'order' => $order,
            'customers' => Customer::active()->select('id', 'name', 'code', 'payment_terms', 'credit_limit')->get(),
            'warehouses' => Warehouse::active()->select('id', 'name')
                ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                    $query->whereIn('id', auth()->user()->managedWarehouses()->pluck('id'));
                })
                ->get(),
            'products' => Product::active()->select('id', 'name', 'sku', 'selling_price', 'tax_id')->get(),
        ]);
    }

    public function update(Request $request, SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        abort_unless(auth()->user()->isManagerOf($request->warehouse_id), 403, 'You are not authorized to update orders for this warehouse.');

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0',
        ]);

        $items = $validated['items'];
        unset($validated['items']);

        $this->salesService->updateOrder($order, $validated, $items);

        return to_route('admin.sales.orders.show', $order)
            ->with('success', 'Sales order updated successfully.');
    }

    public function confirm(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $this->salesService->confirmOrder($order);

        return back()->with('success', 'Order confirmed.');
    }

    public function process(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $this->salesService->processOrder($order); // Marks as shipped, deducts stock

        return back()->with('success', 'Order processed and stock deducted.');
    }

    public function cancel(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $this->salesService->cancelOrder($order);

        return back()->with('success', 'Order cancelled.');
    }

    public function deliver(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $this->salesService->deliverOrder($order);

        return back()->with('success', 'Order marked as delivered.');
    }

    public function payment(Request $request, SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $remaining = $order->total - $order->paid_amount;

        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                function ($attribute, $value, $fail) use ($remaining) {
                    if ($value > $remaining + 0.01) {
                        $fail('The payment amount cannot exceed the remaining balance of '.number_format($remaining, 2));
                    }
                },
            ],
        ]);

        $this->salesService->recordPayment($order, $validated['amount']);

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function destroy(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_ORDERS_VIEW);

        $this->salesService->deleteOrder($order);

        return to_route('admin.sales.orders.index')
            ->with('success', 'Order deleted.');
    }

    public function invoice(SalesOrder $order)
    {
        Gate::authorize(Permissions::SALES_INVOICES_VIEW);

        $this->salesService->createInvoice($order, auth()->id());

        return back()->with('success', 'Invoice created successfully.');
    }
}
