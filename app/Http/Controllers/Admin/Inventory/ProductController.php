<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreProductRequest;
use App\Http\Requests\Admin\Inventory\UpdateProductRequest;
use App\Models\Inventory\Product;
use App\Models\Inventory\ProductImage;
use App\Services\Inventory\CategoryService;
use App\Services\Inventory\ProductService;
use App\Services\Inventory\TaxConfigService;
use App\Services\Inventory\UnitService;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected CategoryService $categoryService,
        protected UnitService $unitService,
        protected TaxConfigService $taxConfigService
    ) {}

    public function index(): Response
    {
        return inertia('Admin/Inventory/Products/Index', [
            'products' => $this->productService->getAllPaginated(
                perPage: request('per_page', 15),
                search: request('search'),
                categoryId: request('category_id'),
                status: request('status') !== null ? (bool) request('status') : null
            ),
            'categories' => $this->categoryService->getHierarchical(),
            'filters' => request()->only(['search', 'per_page', 'category_id', 'status']),
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function create(): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/Products/Create', [
            'categories' => $this->categoryService->getHierarchical(),
            'units' => $this->unitService->getAll(),
            'taxConfigs' => $this->taxConfigService->getAll(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->productService->create($request->validated());

        return to_route('admin.inventory.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product): Response
    {
        return inertia('Admin/Inventory/Products/Show', [
            'product' => $product->load(['category', 'unit', 'tax', 'images']),
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function edit(Product $product): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/Products/Edit', [
            'product' => $product->load(['category', 'unit', 'tax', 'images']),
            'categories' => $this->categoryService->getHierarchical(),
            'units' => $this->unitService->getAll(),
            'taxConfigs' => $this->taxConfigService->getAll(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->productService->update($product, $request->validated());

        return to_route('admin.inventory.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->productService->delete($product);

        return to_route('admin.inventory.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function deleteImage(ProductImage $image): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->productService->deleteImage($image);

        return back()->with('success', 'Image deleted successfully.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->productService->setPrimaryImage($product, $image);

        return back()->with('success', 'Primary image updated.');
    }
}
