<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\SalesInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class SalesInvoiceController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', SalesInvoice::class);

        $invoices = SalesInvoice::query()
            ->with(['customer', 'salesOrder'])
            ->when(!auth()->user()->isSuperAdmin(), function ($query) {
                // LBA: Only show invoices where the related Sales Order belongs to a managed warehouse
                $managedWarehouseIds = auth()->user()->managedWarehouses()->pluck('id');
                $query->whereHas('salesOrder', function ($q) use ($managedWarehouseIds) {
                    $q->whereIn('warehouse_id', $managedWarehouseIds);
                });
            })
            ->latest()
            ->paginate(10);

        return Inertia::render('Admin/Sales/Invoices/Index', [
            'invoices' => $invoices,
        ]);
    }

    public function show(SalesInvoice $invoice)
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['customer', 'salesOrder.items.product', 'createdBy']);

        return Inertia::render('Admin/Sales/Invoices/Show', [
            'invoice' => $invoice,
        ]);
    }
}
