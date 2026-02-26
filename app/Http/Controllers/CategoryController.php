<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\TestCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a paginated list of test categories.
     */
    public function index(Request $request): View
    {
        $categories = TestCategory::withCount('tests')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('test-management.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('test-management.categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        TestCategory::create([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('test-management.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing a category.
     */
    public function edit(TestCategory $category): View
    {
        return view('test-management.categories.edit', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, TestCategory $category): RedirectResponse
    {
        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('test-management.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Delete the specified category (only if no active tests attached).
     */
    public function destroy(TestCategory $category): RedirectResponse
    {
        if (! $category->isDeletable()) {
            return redirect()->route('test-management.categories.index')
                ->with('error', 'Cannot delete category that has active tests assigned to it. Delete those tests first.');
        }

        // Force-delete any soft-deleted tests to clear the FK constraint
        $category->cleanupTrashedTests();

        $category->delete();

        return redirect()->route('test-management.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
