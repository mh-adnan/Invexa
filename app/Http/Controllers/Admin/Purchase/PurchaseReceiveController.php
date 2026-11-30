<?php

namespace App\Http\Controllers\Admin\Purchase;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Batch;
use App\Models\Purchase\PurchaseOrder;
use App\Models\Purchase\PurchaseReceive;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class PurchaseReceiveController extends Controller
{
    public function __construct(protected PurchaseService $purchaseService) {}

    public function index(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_RECEIVES_VIEW);

        $receives = PurchaseReceive::with(['purchaseOrder.supplier', 'warehouse', 'receivedBy'])
            ->when($request->search, fn ($q, $v) => $q->where('receive_number', 'like', "%{$v}%"))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Purchase/Receives/Index', [
            'receives' => $receives,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_RECEIVES_VIEW);

        $order = null;
        if ($request->order_id) {
            $order = PurchaseOrder::with(['items.product', 'supplier', 'warehouse'])
                ->where('id', $request->order_id)
                ->whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_PARTIAL])
                ->first();
        }

        $pendingOrders = PurchaseOrder::with('supplier')
            ->whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_PARTIAL])
            ->get();

        return Inertia::render('Admin/Purchase/Receives/Create', [
            'order' => $order,
            'pendingOrders' => $pendingOrders,
            'batches' => Batch::active()->with('product')->get(['id', 'batch_number', 'product_id']),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_RECEIVES_VIEW);

        $validated = $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'receive_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'items.*.quantity' => 'required|numeric|min:0.0001',
            'items.*.unit_cost' => 'nullable|numeric|min:0',
            'items.*.batch_id' => 'nullable|exists:batches,id',
            'items.*.batch_number' => 'nullable|string|max:100',
            'items.*.manufacturing_date' => 'nullable|date',
            'items.*.expiry_date' => 'nullable|date',
        ]);

        $order = PurchaseOrder::findOrFail($validated['purchase_order_id']);
        $items = $validated['items'];
        unset($validated['items'], $validated['purchase_order_id']);

        $this->purchaseService->receiveGoods($order, $validated, $items);

        return to_route('admin.purchase.receives.index')
            ->with('success', 'Goods received successfully.');
    }

    public function show(PurchaseReceive $receive)
    {
        Gate::authorize(\App\Constants\Permissions::PURCHASE_RECEIVES_VIEW);

        return Inertia::render('Admin/Purchase/Receives/Show', [
            'receive' => $receive->load(['purchaseOrder.supplier', 'items.product', 'items.batch', 'warehouse', 'receivedBy']),
        ]);
    }
}
