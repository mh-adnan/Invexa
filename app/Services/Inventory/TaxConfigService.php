<?php

namespace App\Services\Inventory;

use App\Models\Inventory\TaxConfig;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TaxConfigService
{
    public function getAllPaginated(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return TaxConfig::query()
            ->withCount('products')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return TaxConfig::active()
            ->orderBy('rate')
            ->get();
    }

    public function create(array $data): TaxConfig
    {
        return TaxConfig::create($data);
    }

    public function update(TaxConfig $taxConfig, array $data): TaxConfig
    {
        $taxConfig->update($data);

        return $taxConfig->fresh();
    }

    public function delete(TaxConfig $taxConfig): void
    {
        $taxConfig->delete();
    }
}
