<?php

namespace App\Http\Controllers\Admin\Purchase;

use App\Http\Controllers\Controller;
use App\Models\Purchase\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        $suppliers = Supplier::query()
            ->search($request->search)
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->withCount('purchaseOrders')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Purchase/Suppliers/Index', [
            'suppliers' => $suppliers,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create()
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        return Inertia::render('Admin/Purchase/Suppliers/Create');
    }

    public function store(Request $request)
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:suppliers,code',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'payment_terms' => 'nullable|integer|min:0|max:365',
            'credit_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = collect($validated)->except('image')->toArray();
        $data['code'] = $validated['code'] ?? Supplier::generateCode();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('suppliers', 'public');
        }

        Supplier::create($data);

        return to_route('admin.purchase.suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        return Inertia::render('Admin/Purchase/Suppliers/Show', [
            'supplier' => $supplier->loadCount('purchaseOrders'),
            'recentOrders' => $supplier->purchaseOrders()
                ->with('warehouse')
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }

    public function edit(Supplier $supplier)
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        return Inertia::render('Admin/Purchase/Suppliers/Edit', [
            'supplier' => $supplier,
        ]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'payment_terms' => 'nullable|integer|min:0|max:365',
            'credit_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = collect($validated)->except('image')->toArray();

        if ($request->hasFile('image')) {
            if ($supplier->image) {
                Storage::disk('public')->delete($supplier->image);
            }
            $data['image'] = $request->file('image')->store('suppliers', 'public');
        }

        $supplier->update($data);

        return to_route('admin.purchase.suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        Gate::authorize(\App\Constants\Permissions::SUPPLIERS_VIEW);

        if ($supplier->purchaseOrders()->exists()) {
            return back()->with('error', 'Cannot delete supplier with purchase orders.');
        }

        $supplier->delete();

        return to_route('admin.purchase.suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}
