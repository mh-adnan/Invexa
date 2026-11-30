<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Inventory\StoreCategoryRequest;
use App\Http\Requests\Admin\Inventory\UpdateCategoryRequest;
use App\Models\Inventory\Category;
use App\Services\Inventory\CategoryService;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $categoryService) {}

    public function index(): Response
    {
        return inertia('Admin/Inventory/Categories/Index', [
            'categories' => $this->categoryService->getAllPaginated(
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

        return inertia('Admin/Inventory/Categories/Create', [
            'parentCategories' => $this->categoryService->getParentCategories(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->categoryService->create($request->validated());

        return to_route('admin.inventory.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): Response
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return inertia('Admin/Inventory/Categories/Edit', [
            'category' => $category->load('parent'),
            'parentCategories' => $this->categoryService->getParentCategories()
                ->where('id', '!=', $category->id),
            'can' => [
                'manage' => auth()->user()->isSuperAdmin(),
            ],
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $this->categoryService->update($category, $request->validated());

        return to_route('admin.inventory.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        if ($category->children()->exists()) {
            return back()->with('error', 'Cannot delete category with sub-categories.');
        }

        if ($category->products()->exists()) {
            return back()->with('error', 'Cannot delete category with products.');
        }

        $this->categoryService->delete($category);

        return to_route('admin.inventory.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
