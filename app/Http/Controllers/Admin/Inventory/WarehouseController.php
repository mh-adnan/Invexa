<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreWarehouseRequest;
use App\Http\Requests\Admin\Inventory\UpdateWarehouseRequest;
use App\Models\Inventory\Warehouse;
use App\Models\User;
use App\Services\Inventory\WarehouseService;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class WarehouseController extends Controller
{
    public function __construct(protected WarehouseService $warehouseService) {}

    public function index(): Response
    {
        $managedIds = auth()->user()->isSuperAdmin() ? null : auth()->user()->managedWarehouses()->pluck('id')->toArray();

        return inertia('Admin/Inventory/Warehouses/Index', [
            'warehouses' => $this->warehouseService->getAllPaginated(
                perPage: request('per_page', 15),
                search: request('search'),
                ids: $managedIds
            ),
            'filters' => request()->only(['search', 'per_page']),
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function create(): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/Warehouses/Create', [
            'managers' => User::active()->get(['id', 'name', 'email']),
        ]);
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->warehouseService->create($request->validated());

        return to_route('admin.inventory.warehouses.index')
            ->with('success', 'Warehouse created successfully.');
    }

    public function show(Warehouse $warehouse): Response
    {
        return inertia('Admin/Inventory/Warehouses/Show', [
            'warehouse' => $warehouse->load(['manager', 'locations']),
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function edit(Warehouse $warehouse): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/Warehouses/Edit', [
            'warehouse' => $warehouse->load('manager'),
            'managers' => User::active()->get(['id', 'name', 'email']),
        ]);
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->warehouseService->update($warehouse, $request->validated());

        return to_route('admin.inventory.warehouses.index')
            ->with('success', 'Warehouse updated successfully.');
    }

    public function destroy(Warehouse $warehouse): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        if ($warehouse->is_default) {
            return back()->with('error', 'Cannot delete default warehouse.');
        }

        $this->warehouseService->delete($warehouse);

        return to_route('admin.inventory.warehouses.index')
            ->with('success', 'Warehouse deleted successfully.');
    }

    public function setDefault(Warehouse $warehouse): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->warehouseService->setDefault($warehouse);

        return back()->with('success', 'Default warehouse updated.');
    }
}
