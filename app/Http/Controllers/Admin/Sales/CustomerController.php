<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Constants\Permissions;
use App\Http\Controllers\Controller;
use App\Models\Sales\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        $filters = $request->only(['search', 'status', 'type']);

        $customers = Customer::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->type, fn ($q, $t) => $q->where('customer_type', $t))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Sales/Customers/Index', [
            'customers' => $customers,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        return Inertia::render('Admin/Sales/Customers/Create', [
            'code' => Customer::generateCode(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:customers',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'payment_terms' => 'required|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'customer_type' => 'required|in:retail,wholesale,distributor',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = collect($validated)->except('image')->toArray();
        $data['billing_address'] = $request->address;
        $data['shipping_address'] = $request->address;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('customers', 'public');
        }

        Customer::create($data);

        return to_route('admin.sales.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        $customer->loadCount('salesOrders', 'invoices');

        $recentOrders = $customer->salesOrders()
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Admin/Sales/Customers/Show', [
            'customer' => $customer,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function edit(Customer $customer)
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        return Inertia::render('Admin/Sales/Customers/Edit', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:50',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'payment_terms' => 'required|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'customer_type' => 'required|in:retail,wholesale,distributor',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = collect($validated)->except('image')->toArray();
        $data['billing_address'] = $request->address;
        $data['shipping_address'] = $request->address;

        if ($request->hasFile('image')) {
            if ($customer->image) {
                Storage::disk('public')->delete($customer->image);
            }
            $data['image'] = $request->file('image')->store('customers', 'public');
        }

        $customer->update($data);

        return to_route('admin.sales.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        Gate::authorize(Permissions::CUSTOMERS_VIEW);

        if ($customer->salesOrders()->exists()) {
            return back()->with('error', 'Cannot delete customer with existing orders.');
        }

        $customer->delete();

        return to_route('admin.sales.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
