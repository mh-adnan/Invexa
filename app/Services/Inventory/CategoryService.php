<?php

namespace App\Services\Inventory;

use App\Models\Inventory\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryService
{
    public function getAllPaginated(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        $paginator = Category::query()
            ->with('parent')
            ->withCount('children')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate($perPage);

        // Get all categories with direct product counts to calculate recursive totals
        $allCategories = Category::withCount('products')->get();

        foreach ($paginator->items() as $category) {
            $category->products_count = $this->calculateRecursiveProductCount($category, $allCategories);
        }

        return $paginator;
    }

    protected function calculateRecursiveProductCount(Category $category, Collection $allCategories): int
    {
        $count = $allCategories->firstWhere('id', $category->id)->products_count ?? 0;

        $children = $allCategories->where('parent_id', $category->id);
        foreach ($children as $child) {
            $count += $this->calculateRecursiveProductCount($child, $allCategories);
        }

        return $count;
    }

    public function getAll(): Collection
    {
        return Category::with('parent')
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    public function getParentCategories(): Collection
    {
        return Category::parentCategories()
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category->fresh();
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }

    public function getHierarchical(): array
    {
        $categories = Category::active()
            ->orderBy('sort_order')
            ->get();

        return $this->formatFlattenedHierarchy($categories);
    }

    protected function formatFlattenedHierarchy($categories, $parentId = null, $depth = 0): array
    {
        $result = [];
        $subset = $categories->where('parent_id', $parentId);

        foreach ($subset as $category) {
            $category->name = str_repeat('— ', $depth) . $category->name;
            $result[] = $category;
            $result = array_merge($result, $this->formatFlattenedHierarchy($categories, $category->id, $depth + 1));
        }

        return $result;
    }
}
