<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNormalRangeRequest;
use App\Http\Requests\StoreTestRequest;
use App\Http\Requests\UpdateNormalRangeRequest;
use App\Http\Requests\UpdateTestRequest;
use App\Models\Test;
use App\Models\TestCategory;
use App\Models\TestNormalRange;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestController extends Controller
{
    /**
     * Display a paginated list of tests with eager-loaded categories.
     */
    public function index(Request $request): View
    {
        $tests = Test::with('category')
            ->withCount('normalRanges')
            ->when($request->input('category'), function ($q, $categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->when($request->input('search'), function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                          ->orWhere('short_name', 'like', "%{$search}%")
                          ->orWhere('id', $search)
                          ->orWhere('test_code', $search);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $categories = TestCategory::orderBy('name')->get();

        return view('test-management.tests.index', compact('tests', 'categories'));
    }

    /**
     * Show the form for creating a new test.
     */
    public function create(): View
    {
        $categories = TestCategory::orderBy('name')->get();

        return view('test-management.tests.create', compact('categories'));
    }

    /**
     * Store a newly created test.
     */
    public function store(StoreTestRequest $request): RedirectResponse
    {
        Test::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'short_name'  => $request->short_name,
            'price'       => $request->price,
            'unit'        => $request->unit,
            'is_active'   => $request->boolean('is_active', true),
            'test_frequency'    => $request->test_frequency,
            'report_turnaround' => $request->report_turnaround,
        ]);

        return redirect()->route('test-management.tests.index')
            ->with('success', 'Test created successfully.');
    }

    /**
     * Display the specified test with its normal ranges.
     */
    public function show(Test $test): View
    {
        $test->load(['category', 'normalRanges']);

        return view('test-management.tests.show', compact('test'));
    }

    /**
     * Show the form for editing a test.
     */
    public function edit(Test $test): View
    {
        $categories = TestCategory::orderBy('name')->get();

        return view('test-management.tests.edit', compact('test', 'categories'));
    }

    /**
     * Update the specified test.
     */
    public function update(UpdateTestRequest $request, Test $test): RedirectResponse
    {
        $test->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'short_name'  => $request->short_name,
            'price'       => $request->price,
            'unit'        => $request->unit,
            'is_active'   => $request->boolean('is_active', true),
            'test_frequency'    => $request->test_frequency,
            'report_turnaround' => $request->report_turnaround,
        ]);

        return redirect()->route('test-management.tests.show', $test)
            ->with('success', 'Test updated successfully.');
    }

    /**
     * Toggle the active status of a test.
     */
    public function toggleActive(Test $test): RedirectResponse
    {
        $test->update(['is_active' => ! $test->is_active]);

        $status = $test->is_active ? 'activated' : 'deactivated';

        return redirect()->back()
            ->with('success', "Test {$status} successfully.");
    }

    /**
     * Soft-delete the specified test (only if not used in reports).
     */
    public function destroy(Test $test): RedirectResponse
    {
        if (! $test->isDeletable()) {
            return redirect()->route('test-management.tests.index')
                ->with('error', 'Cannot delete test that is used in reports.');
        }

        $test->delete();

        return redirect()->route('test-management.tests.index')
            ->with('success', 'Test deleted successfully.');
    }

    // ─── Normal Range Management (nested on test) ──────────

    /**
     * Store a new normal range for a test.
     */
    public function storeNormalRange(StoreNormalRangeRequest $request, Test $test): RedirectResponse
    {
        $test->normalRanges()->create([
            'gender'    => $request->gender,
            'min_value' => $request->min_value,
            'max_value' => $request->max_value,
        ]);

        return redirect()->route('test-management.tests.show', $test)
            ->with('success', 'Normal range added successfully.');
    }

    /**
     * Update an existing normal range.
     */
    public function updateNormalRange(UpdateNormalRangeRequest $request, Test $test, TestNormalRange $range): RedirectResponse
    {
        $range->update([
            'gender'    => $request->gender,
            'min_value' => $request->min_value,
            'max_value' => $request->max_value,
        ]);

        return redirect()->route('test-management.tests.show', $test)
            ->with('success', 'Normal range updated successfully.');
    }

    /**
     * Delete a normal range.
     */
    public function destroyNormalRange(Test $test, TestNormalRange $range): RedirectResponse
    {
        $range->delete();

        return redirect()->route('test-management.tests.show', $test)
            ->with('success', 'Normal range deleted successfully.');
    }
}
