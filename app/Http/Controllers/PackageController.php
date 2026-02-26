<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use App\Models\Package;
use App\Models\Test;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PackageController extends Controller
{
    /**
     * Display a paginated list of packages.
     */
    public function index(Request $request): View
    {
        $packages = Package::withCount('tests')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('test-management.packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new package.
     */
    public function create(): View
    {
        $tests = Test::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('test-management.packages.create', compact('tests'));
    }

    /**
     * Store a newly created package with its tests using a transaction.
     */
    public function store(StorePackageRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $package = Package::create([
                'name'        => $request->name,
                'total_price' => $request->total_price,
                'is_active'   => $request->boolean('is_active', true),
            ]);

            $package->tests()->attach($request->tests);
        });

        return redirect()->route('test-management.packages.index')
            ->with('success', 'Package created successfully.');
    }

    /**
     * Display the specified package with its tests.
     */
    public function show(Package $package): View
    {
        $package->load('tests.category');

        return view('test-management.packages.show', compact('package'));
    }

    /**
     * Show the form for editing a package.
     */
    public function edit(Package $package): View
    {
        $package->load('tests');
        $tests = Test::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('test-management.packages.edit', compact('package', 'tests'));
    }

    /**
     * Update the specified package and its tests using a transaction.
     */
    public function update(UpdatePackageRequest $request, Package $package): RedirectResponse
    {
        DB::transaction(function () use ($request, $package) {
            $package->update([
                'name'        => $request->name,
                'total_price' => $request->total_price,
                'is_active'   => $request->boolean('is_active', true),
            ]);

            $package->tests()->sync($request->tests);
        });

        return redirect()->route('test-management.packages.show', $package)
            ->with('success', 'Package updated successfully.');
    }

    /**
     * Soft-delete the specified package.
     */
    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('test-management.packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}
