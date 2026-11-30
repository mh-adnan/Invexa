<?php

namespace App\Services\Inventory;

use App\Models\Inventory\Product;
use App\Models\Inventory\ProductImage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function getAllPaginated(
        int $perPage = 15,
        ?string $search = null,
        ?int $categoryId = null,
        ?bool $status = null
    ): LengthAwarePaginator {
        return Product::query()
            ->with(['category', 'unit', 'tax', 'images', 'primary_image'])
            ->when($search, fn ($q) => $q->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            }))
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId)
                  ->orWhereHas('category', fn ($query) => $query->where('parent_id', $categoryId));
            })
            ->when($status !== null, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Product::with(['category', 'unit'])
            ->active()
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): Product
    {
        $product = Product::create($data);

        if (isset($data['images']) && is_array($data['images'])) {
            $this->uploadImages($product, $data['images']);
        }

        return $product->load(['category', 'unit', 'tax', 'images']);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        if (isset($data['images']) && is_array($data['images'])) {
            $this->uploadImages($product, $data['images']);
        }

        return $product->fresh(['category', 'unit', 'tax', 'images']);
    }

    public function delete(Product $product): void
    {
        $this->deleteAllImages($product);
        $product->delete();
    }

    public function uploadImages(Product $product, array $images): void
    {
        $existingCount = $product->images()->count();

        foreach ($images as $index => $image) {
            if ($image instanceof UploadedFile) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }
    }

    public function deleteImage(ProductImage $image): void
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
    }

    public function setPrimaryImage(Product $product, ProductImage $image): void
    {
        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
    }

    protected function deleteAllImages(Product $product): void
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $product->images()->delete();
    }

    public function findBySku(string $sku): ?Product
    {
        return Product::where('sku', $sku)->first();
    }

    public function findByBarcode(string $barcode): ?Product
    {
        return Product::where('barcode', $barcode)->first();
    }
}
