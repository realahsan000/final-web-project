<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientSearchController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// ─── Authenticated Routes ──────────────────────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // ─── Password Management (exempt from force-change middleware) ──
    Route::get('password/change', [PasswordController::class, 'showChangeForm'])
        ->name('password.change');

    Route::post('password/change', [PasswordController::class, 'changePassword'])
        ->name('password.update');

    // Dashboard — accessible by all authenticated users
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // ─── Routes accessible by Admin (full access) ──────────
    // Admin user management
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('users', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::patch('users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });

    // ─── Patient: Admin-only actions ───────────────────────
    Route::middleware('admin')->group(function () {
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
    });

    // ─── Receptionist Routes (Admin + Receptionist) ────────
    Route::middleware('receptionist')->group(function () {
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::post('/patients/{patient}/visits', [PatientController::class, 'storeVisit'])->name('patients.visits.store');

        Route::get('/billing', function () {
            return view('billing');
        })->name('billing');
    });

    // ─── Technician Routes (Admin + Technician) ────────────
    Route::middleware('technician')->group(function () {
        // Technician read-only patient access
        Route::get('/patients-view', [PatientController::class, 'index'])->name('patients.readonly');
        Route::get('/patients-view/{patient}', [PatientController::class, 'show'])->name('patients.readonly.show');

        Route::get('/tests', function () {
            return view('tests');
        })->name('tests');

        Route::get('/reports', function () {
            return view('reports');
        })->name('reports');
    });

    // ─── Patient Smart Search (all authenticated roles) ─────
    Route::get('/patient-search', [PatientSearchController::class, 'index'])->name('patient.search');
    Route::get('/patient-search/results', [PatientSearchController::class, 'search'])->name('patient.search.results');

    // ─── Shared Routes (all authenticated users) ───────────
    Route::get('/accounts', function () {
        return view('accounts');
    })->name('accounts');

    Route::get('/inventory', function () {
        return view('inventory');
    })->name('inventory');

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');
});
