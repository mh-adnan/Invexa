<?php

namespace App\Services\Inventory;

use App\Models\Inventory\UnitOfMeasurement;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UnitService
{
    public function getAllPaginated(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return UnitOfMeasurement::query()
            ->withCount('products')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return UnitOfMeasurement::active()
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): UnitOfMeasurement
    {
        return UnitOfMeasurement::create($data);
    }

    public function update(UnitOfMeasurement $unit, array $data): UnitOfMeasurement
    {
        $unit->update($data);

        return $unit->fresh();
    }

    public function delete(UnitOfMeasurement $unit): void
    {
        $unit->delete();
    }
}
