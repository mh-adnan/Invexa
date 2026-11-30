<?php

namespace App\Services\Inventory;

use App\Models\Inventory\Warehouse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class WarehouseService
{
    public function getAllPaginated(int $perPage = 15, ?string $search = null, ?array $ids = null): LengthAwarePaginator
    {
        return Warehouse::query()
            ->with('manager')
            ->withCount('locations')
            ->when($ids, fn ($q) => $q->whereIn('id', $ids))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%"))
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Warehouse::active()
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): Warehouse
    {
        return Warehouse::create($data);
    }

    public function update(Warehouse $warehouse, array $data): Warehouse
    {
        $warehouse->update($data);

        return $warehouse->fresh();
    }

    public function delete(Warehouse $warehouse): void
    {
        $warehouse->delete();
    }

    public function getDefault(): ?Warehouse
    {
        return Warehouse::getDefault();
    }

    public function setDefault(Warehouse $warehouse): void
    {
        $warehouse->update(['is_default' => true]);
    }
}
