<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreTaxConfigRequest;
use App\Http\Requests\Admin\Inventory\UpdateTaxConfigRequest;
use App\Models\Inventory\TaxConfig;
use App\Services\Inventory\TaxConfigService;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class TaxConfigController extends Controller
{
    public function __construct(protected TaxConfigService $taxConfigService) {}

    public function index(): Response
    {
        return inertia('Admin/Inventory/TaxConfigs/Index', [
            'taxConfigs' => $this->taxConfigService->getAllPaginated(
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

        return inertia('Admin/Inventory/TaxConfigs/Create');
    }

    public function store(StoreTaxConfigRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->taxConfigService->create($request->validated());

        return to_route('admin.inventory.tax-configs.index')
            ->with('success', 'Tax configuration created successfully.');
    }

    public function edit(TaxConfig $taxConfig): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/TaxConfigs/Show', [ // Assuming show method exists
            'taxConfig' => $taxConfig,
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function update(UpdateTaxConfigRequest $request, TaxConfig $taxConfig): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->taxConfigService->update($taxConfig, $request->validated());

        return to_route('admin.inventory.tax-configs.index')
            ->with('success', 'Tax configuration updated successfully.');
    }

    public function destroy(TaxConfig $taxConfig): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        if ($taxConfig->products()->exists()) {
            return back()->with('error', 'Cannot delete tax used by products.');
        }

        $this->taxConfigService->delete($taxConfig);

        return to_route('admin.inventory.tax-configs.index')
            ->with('success', 'Tax configuration deleted successfully.');
    }
}
