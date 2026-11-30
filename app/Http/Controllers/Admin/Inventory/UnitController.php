<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreUnitRequest;
use App\Http\Requests\Admin\Inventory\UpdateUnitRequest;
use App\Models\Inventory\UnitOfMeasurement;
use App\Services\Inventory\UnitService;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class UnitController extends Controller
{
    public function __construct(protected UnitService $unitService) {}

    public function index(): Response
    {
        return inertia('Admin/Inventory/Units/Index', [
            'units' => $this->unitService->getAllPaginated(
                perPage: request('per_page', 15),
                search: request('search')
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

        return inertia('Admin/Inventory/Units/Create');
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->unitService->create($request->validated());

        return to_route('admin.inventory.units.index')
            ->with('success', 'Unit created successfully.');
    }

    public function edit(UnitOfMeasurement $unit): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/Units/Show', [ // Assuming show method exists
            'unit' => $unit,
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function update(UpdateUnitRequest $request, UnitOfMeasurement $unit): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->unitService->update($unit, $request->validated());

        return to_route('admin.inventory.units.index')
            ->with('success', 'Unit updated successfully.');
    }

    public function destroy(UnitOfMeasurement $unit): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        if ($unit->products()->exists()) {
            return back()->with('error', 'Cannot delete unit used by products.');
        }

        $this->unitService->delete($unit);

        return to_route('admin.inventory.units.index')
            ->with('success', 'Unit deleted successfully.');
    }
}
