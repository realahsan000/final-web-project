<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorCommissionController;
use App\Http\Controllers\ReferralReportController;
use App\Http\Controllers\LabReportController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientSearchController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfitLossController;
use App\Http\Controllers\ReagentController;
use App\Http\Controllers\LowStockController;
use App\Http\Controllers\ReagentBatchController;
use App\Http\Controllers\ExpiryAlertController;
use App\Http\Controllers\SmsNotificationController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\CashEntryController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AppointmentBookingController;
use App\Http\Controllers\Patient\PatientAuthController;
use App\Http\Controllers\Patient\PatientPortalController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════════════════
//  R25: PUBLIC REPORT VERIFICATION (no auth required)
// ═══════════════════════════════════════════════════════════
Route::get('/verify-report/{token}', [VerificationController::class, 'verify'])
    ->middleware('throttle:30,1')
    ->name('report.verify');

// ═══════════════════════════════════════════════════════════
//  R24: PATIENT PORTAL ROUTES
// ═══════════════════════════════════════════════════════════

// Patient Portal — Guest (login/register)
Route::prefix('patient')->name('patient.')->middleware('patient.guest')->group(function () {
    Route::get('login',  [PatientAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [PatientAuthController::class, 'login'])->name('login.submit');

    Route::get('register',  [PatientAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [PatientAuthController::class, 'register'])->name('register.submit');

    Route::get('forgot-password',  [PatientAuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('forgot-password', [PatientAuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('reset-password/{token}',  [PatientAuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password',         [PatientAuthController::class, 'resetPassword'])->name('password.update');
});

// Patient Portal — Authenticated
Route::prefix('patient')->name('patient.')->middleware('patient.auth')->group(function () {
    Route::post('logout', [PatientAuthController::class, 'logout'])->name('logout');

    Route::get('dashboard',    [PatientPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('reports',      [PatientPortalController::class, 'reports'])->name('reports');
    Route::get('reports/{id}/download', [PatientPortalController::class, 'downloadReport'])->name('reports.download');
    Route::get('appointments', [PatientPortalController::class, 'appointments'])->name('appointments');
    Route::get('profile',      [PatientPortalController::class, 'profile'])->name('profile');
    Route::put('profile',      [PatientPortalController::class, 'updateProfile'])->name('profile.update');

    Route::patch('notifications/{id}/read', [PatientPortalController::class, 'markNotificationRead'])->name('notifications.read');
});

// ─── Public Appointment Booking (R23) ──────────────────────
Route::get('appointments/book', [AppointmentBookingController::class, 'showForm'])->name('appointments.book');
Route::get('appointments/book/slots', [AppointmentBookingController::class, 'getSlots'])->name('appointments.book.slots');
Route::post('appointments/book', [AppointmentBookingController::class, 'book'])->name('appointments.book.store');
Route::get('appointments/book/success', [AppointmentBookingController::class, 'success'])->name('appointments.book.success');

// ─── Guest Routes ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class , 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class , 'store']);
});

// ─── Authenticated Routes ──────────────────────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class , 'destroy'])
        ->name('logout');

    // ─── Password Management (exempt from force-change middleware) ──
    Route::get('password/change', [PasswordController::class , 'showChangeForm'])
        ->name('password.change');

    Route::post('password/change', [PasswordController::class , 'changePassword'])
        ->name('password.update');

    // API for dynamic lock check
    Route::get('/api/reports/check-recent-lock', [LabReportController::class, 'checkRecentLock'])->name('api.reports.check-recent-lock');
    Route::get('/api/reports/check-visit-count', [LabReportController::class, 'checkVisitCount'])->name('api.reports.check-visit-count');

    // Dashboard — accessible by all authenticated users
    Route::get('/', [\App\Http\Controllers\DashboardController::class , 'index'])->name('dashboard');

    // ─── Routes accessible by Admin (full access) ──────────
    // Admin user management
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('users', [UserManagementController::class , 'index'])->name('users.index');
            Route::get('users/create', [UserManagementController::class , 'create'])->name('users.create');
            Route::post('users', [UserManagementController::class , 'store'])->name('users.store');
            Route::get('users/{user}/edit', [UserManagementController::class , 'edit'])->name('users.edit');
            Route::put('users/{user}', [UserManagementController::class , 'update'])->name('users.update');
            Route::patch('users/{user}/toggle-status', [UserManagementController::class , 'toggleStatus'])->name('users.toggle-status');
            Route::post('users/{user}/reset-password', [UserManagementController::class , 'resetPassword'])->name('users.reset-password');
            Route::delete('users/{user}', [UserManagementController::class , 'destroy'])->name('users.destroy');

            // ─── R21: Backup Management ───────────────────────
            Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
            Route::post('backups', [BackupController::class, 'createBackup'])->name('backups.create');
            Route::get('backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
            Route::post('backups/{backup}/restore', [BackupController::class, 'restore'])->name('backups.restore');
            Route::delete('backups/{backup}', [BackupController::class, 'destroy'])->name('backups.destroy');

            // ─── R22: SMS Notification Management ────────────
            Route::get('sms-notifications', [SmsNotificationController::class, 'index'])->name('sms-notifications.index');
            Route::get('sms-notifications/{smsNotification}', [SmsNotificationController::class, 'show'])->name('sms-notifications.show');
            Route::post('sms-notifications/{smsNotification}/resend', [SmsNotificationController::class, 'resend'])->name('sms-notifications.resend');
            Route::delete('sms-notifications/{smsNotification}', [SmsNotificationController::class, 'destroy'])->name('sms-notifications.destroy');
        }
        );

        // ─── Patient & Doctor: Admin-only actions ───────────────────────
        Route::middleware('admin')->group(function () {
            Route::delete('/patients/{patient}', [PatientController::class , 'destroy'])->name('patients.destroy');

            // Doctors and Commissions (R16)
            Route::resource('doctors', DoctorController::class)->except(['show']);
            Route::get('commissions', [DoctorCommissionController::class , 'index'])->name('commissions.index');
            Route::get('commissions/{doctor}/detail', [DoctorCommissionController::class, 'doctorDetail'])->name('commissions.doctor-detail');
            Route::get('commissions/{doctor}/receipt', [DoctorCommissionController::class, 'printReceipt'])->name('commissions.receipt');
            Route::patch('commissions/{commission}/pay', [DoctorCommissionController::class , 'markAsPaid'])->name('commissions.pay');

            // Referral Report (R17)
            Route::get('referral-report', [ReferralReportController::class , 'index'])->name('referral-report.index');
            Route::get('referral-report/export', [ReferralReportController::class , 'exportPdf'])->name('referral-report.export');
            Route::get('referral-report/{doctor}', [ReferralReportController::class , 'show'])->name('referral-report.show');

            // Staff Salary Management
            Route::prefix('admin')->name('admin.')->group(function() {
                Route::get('staff', [\App\Http\Controllers\StaffController::class, 'index'])->name('staff.index');
                Route::post('staff', [\App\Http\Controllers\StaffController::class, 'store'])->name('staff.store');
                Route::put('staff/{staff}', [\App\Http\Controllers\StaffController::class, 'update'])->name('staff.update');
                Route::delete('staff/{staff}', [\App\Http\Controllers\StaffController::class, 'destroy'])->name('staff.destroy');
                Route::post('staff/{staff}/pay', [\App\Http\Controllers\StaffController::class, 'paySalary'])->name('staff.pay');

                // Salesman Management
                Route::get('salesmen', [\App\Http\Controllers\SalesmanController::class, 'index'])->name('salesmen.index');
                Route::get('salesmen/ledger', [\App\Http\Controllers\SalesmanController::class, 'ledger'])->name('salesmen.ledger');
                Route::get('salesmen/payments/{payment}/receipt', [\App\Http\Controllers\SalesmanController::class, 'receipt'])->name('salesmen.receipt');
                Route::post('salesmen', [\App\Http\Controllers\SalesmanController::class, 'store'])->name('salesmen.store');
                Route::put('salesmen/{salesman}', [\App\Http\Controllers\SalesmanController::class, 'update'])->name('salesmen.update');
                Route::delete('salesmen/{salesman}', [\App\Http\Controllers\SalesmanController::class, 'destroy'])->name('salesmen.destroy');
                Route::post('salesmen/{salesman}/purchase', [\App\Http\Controllers\SalesmanController::class, 'addPurchase'])->name('salesmen.purchase');
                Route::post('salesmen/{salesman}/payment', [\App\Http\Controllers\SalesmanController::class, 'makePayment'])->name('salesmen.payment');
            });

            // Quick Edit Report (Admin only)
            Route::get('api/search-reports', [LabReportController::class, 'apiSearch'])->name('api.search-reports');
            Route::get('lab-reports/{labReport}/edit', [LabReportController::class, 'edit'])->name('lab-reports.edit');
            Route::put('lab-reports/{labReport}', [LabReportController::class, 'update'])->name('lab-reports.update');
        }
        );

        // ─── Receptionist Routes (Admin + Receptionist) ────────
        Route::middleware('receptionist')->group(function () {
            Route::get('/patients', [PatientController::class , 'index'])->name('patients.index');
            Route::get('/patients/create', [PatientController::class , 'create'])->name('patients.create');
            Route::post('/patients', [PatientController::class , 'store'])->name('patients.store');
            Route::get('/patients/{patient}', [PatientController::class , 'show'])->name('patients.show');
            Route::get('/patients/{patient}/edit', [PatientController::class , 'edit'])->name('patients.edit');
            Route::put('/patients/{patient}', [PatientController::class , 'update'])->name('patients.update');
            Route::post('/patients/{patient}/visits', [PatientController::class , 'storeVisit'])->name('patients.visits.store');

            // API route for active doctors
            Route::get('/api/doctors/active', [DoctorController::class , 'activeList'])->name('api.doctors.active');

            Route::resource('invoices', \App\Http\Controllers\InvoiceController::class)->except(['edit', 'update', 'destroy']);
            Route::post('invoices/{invoice}/payments', [\App\Http\Controllers\PaymentController::class , 'store'])->name('invoices.payments.store');
            Route::get('invoices/generate-slip/{labReport}', [\App\Http\Controllers\InvoiceController::class, 'generateSlipFromReport'])->name('invoices.generate-slip');

            // ─── Financial Reports & Cash Entries (R13) ────────
            Route::get('/financial-reports', [FinancialReportController::class , 'dashboard'])->name('financial-reports.dashboard');
            Route::get('/financial-reports/daily', [FinancialReportController::class , 'dailyReport'])->name('financial-reports.daily');

            Route::resource('cash-entries', CashEntryController::class)->only(['index', 'create', 'store']);

            // Receptionist: read-only report access
            Route::get('/reports-view', [ReportController::class , 'index'])->name('reports.readonly');
            Route::get('/reports-view/{report}', [ReportController::class , 'show'])->name('reports.readonly.show');

            // ─── R23: Appointment Management (Admin + Receptionist) ────────
            Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
            Route::get('/appointments/available-slots', [AppointmentController::class, 'availableSlots'])->name('appointments.available-slots');
            Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
            Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
            Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
            Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
            Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
            Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
        }
        );

        // ─── Admin Clinical Routes (Result Entry & Reports) ────────────
        Route::middleware('admin')->group(function () {
            // ═══════════════════════════════════════════════════════
            //  REPORT MODULE (R7)
            // ═══════════════════════════════════════════════════════
            Route::name('reports.')->prefix('reports')->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::get('/create', [ReportController::class, 'create'])->name('create');
                Route::post('/', [ReportController::class, 'store'])->name('store');
                Route::get('/{report}', [ReportController::class, 'show'])->name('show');
                Route::get('/{report}/results', [ReportController::class, 'enterResults'])->name('results.enter');
                Route::put('/{report}/results', [ReportController::class, 'saveResults'])->name('results.save');
                Route::patch('/{report}/complete', [ReportController::class, 'markCompleted'])->name('complete');
            });

            // AJAX: get tests for a package
            Route::get('/api/packages/{package}/tests', [ReportController::class, 'packageTests'])->name('api.package.tests');

            // ═══════════════════════════════════════════════════════
            //  RESULT ENTRY MODULE (R9)
            // ═══════════════════════════════════════════════════════
            Route::name('lab-reports.')->prefix('lab-reports')->group(function () {
                Route::get('/', [LabReportController::class, 'index'])->name('index');
                Route::get('/create', [LabReportController::class, 'create'])->name('create');
                Route::post('/', [LabReportController::class, 'store'])->name('store');
                Route::get('/{labReport}', [LabReportController::class, 'show'])->name('show');
                Route::get('/{labReport}/results', [LabReportController::class, 'enterResults'])->name('results.enter');
                Route::put('/{labReport}/results', [LabReportController::class, 'saveResults'])->name('results.save');
                Route::patch('/{labReport}/complete', [LabReportController::class, 'markCompleted'])->name('complete');
            });

            // AJAX: get visits for a patient (used by R9 create form)
            Route::get('/api/patients/{patient}/visits', [LabReportController::class, 'visitsByPatient'])->name('api.patient.visits');
            Route::get('/api/tests/{test}/components', [LabReportController::class, 'testComponents'])->name('api.tests.components');
        });

            // ─── PDF Routes (Admin + Receptionist) ───
            // Note: Technician authorization is handled inside the ReportPdfController
            Route::middleware('receptionist')->prefix('lab-reports/{labReport}')->name('lab-reports.')->group(function () {
            Route::get('/preview', [\App\Http\Controllers\ReportPdfController::class , 'preview'])->name('preview');
            Route::post('/generate-pdf', [\App\Http\Controllers\ReportPdfController::class , 'generate'])->name('generate-pdf');
            Route::get('/download', [\App\Http\Controllers\ReportPdfController::class , 'download'])->name('download');
            Route::get('/print', [\App\Http\Controllers\ReportPdfController::class , 'print'])->name('print');
            Route::post('/send-sms', [\App\Http\Controllers\LabReportController::class, 'sendSms'])->name('send-sms');
        }
        );

        // ═══════════════════════════════════════════════════════
        //  TEST MANAGEMENT MODULE (R6)
        // ═══════════════════════════════════════════════════════
        Route::name('test-management.')->prefix('test-management')->group(function () {

            // ─── Admin CUD routes (must be BEFORE wildcard routes) ─────
            Route::middleware('admin')->group(function () {
                    // Categories
                    Route::get('categories/create', [CategoryController::class , 'create'])->name('categories.create');
                    Route::post('categories', [CategoryController::class , 'store'])->name('categories.store');
                    Route::get('categories/{category}/edit', [CategoryController::class , 'edit'])->name('categories.edit');
                    Route::put('categories/{category}', [CategoryController::class , 'update'])->name('categories.update');
                    Route::delete('categories/{category}', [CategoryController::class , 'destroy'])->name('categories.destroy');

                    // Tests
                    Route::get('tests/create', [TestController::class , 'create'])->name('tests.create');
                    Route::post('tests', [TestController::class , 'store'])->name('tests.store');
                    Route::get('tests/{test}/edit', [TestController::class , 'edit'])->name('tests.edit');
                    Route::put('tests/{test}', [TestController::class , 'update'])->name('tests.update');
                    Route::patch('tests/{test}/toggle-active', [TestController::class , 'toggleActive'])->name('tests.toggle-active');
                    Route::delete('tests/{test}', [TestController::class , 'destroy'])->name('tests.destroy');

                    // Normal Ranges (nested under test)
                    Route::post('tests/{test}/normal-ranges', [TestController::class , 'storeNormalRange'])->name('tests.normal-ranges.store');
                    Route::put('tests/{test}/normal-ranges/{range}', [TestController::class , 'updateNormalRange'])->name('tests.normal-ranges.update');
                    Route::delete('tests/{test}/normal-ranges/{range}', [TestController::class , 'destroyNormalRange'])->name('tests.normal-ranges.destroy');

                    // Components (nested under test)
                    Route::put('tests/{test}/components/{component}', [TestController::class , 'updateComponent'])->name('tests.components.update');
                    Route::patch('tests/{test}/components/{component}/reorder', [TestController::class , 'reorderComponent'])->name('tests.components.reorder');

                    // Packages
                    Route::get('packages/create', [PackageController::class , 'create'])->name('packages.create');
                    Route::post('packages', [PackageController::class , 'store'])->name('packages.store');
                    Route::get('packages/{package}/edit', [PackageController::class , 'edit'])->name('packages.edit');
                    Route::put('packages/{package}', [PackageController::class , 'update'])->name('packages.update');
                    Route::delete('packages/{package}', [PackageController::class , 'destroy'])->name('packages.destroy');
                }
                );

                // ─── Read routes (Admin + Technician + Receptionist) ──────────
                Route::middleware('staff')->group(function () {
                    // Categories
                    Route::get('categories', [CategoryController::class , 'index'])->name('categories.index');

                    // Tests
                    Route::get('tests', [TestController::class , 'index'])->name('tests.index');
                    Route::get('tests/{test}', [TestController::class , 'show'])->name('tests.show');

                    // Packages
                    Route::get('packages', [PackageController::class , 'index'])->name('packages.index');
                    Route::get('packages/{package}', [PackageController::class , 'show'])->name('packages.show');
                }
                );
            }
            );

            // ─── Patient Smart Search (all authenticated roles) ─────
            Route::get('/patient-search', [PatientSearchController::class , 'index'])->name('patient.search');
            Route::get('/patient-search/autocomplete', [PatientSearchController::class , 'autocomplete'])->name('patient.search.autocomplete');
            Route::get('/patient-search/results', [PatientSearchController::class , 'search'])->name('patient.search.results');

            // ─── Shared Routes (all authenticated users) ───────────
            Route::get('/billing', [\App\Http\Controllers\BillingController::class , 'index'])->name('billing');
            Route::put('/billing/{report}', [\App\Http\Controllers\BillingController::class , 'update'])->name('billing.update');

            // ─── R14: Expense Management (Shared) ───────────
            Route::resource('expense-categories', ExpenseCategoryController::class);
            Route::get('expenses/daily-slip', [ExpenseController::class, 'dailySlip'])->name('expenses.daily-slip');
            Route::resource('expenses', ExpenseController::class);
            Route::post('expenses/{expense}/approve', [ExpenseController::class , 'approve'])->name('expenses.approve')
                ->middleware('admin'); // Only admins can approve
            Route::post('expenses/{expense}/reject', [ExpenseController::class , 'reject'])->name('expenses.reject')
                ->middleware('admin'); // Only admins can reject
        
            // ─── R15: Profit & Loss Report ───────────
            Route::get('/profit-loss', [ProfitLossController::class , 'index'])->name('profit-loss.index');
            Route::get('/profit-loss/export', [ProfitLossController::class , 'export'])->name('profit-loss.export');

            Route::get('/accounts', function () {
            return view('accounts');
        }
        )->name('accounts');

        // ─── R19: Inventory & Low Stock Alerts ───────────
        Route::resource('reagents', ReagentController::class);
        Route::patch('reagents/{reagent}/update-stock', [ReagentController::class , 'updateStock'])->name('reagents.update-stock');
        Route::patch('reagents/{reagent}/toggle-status', [ReagentController::class , 'toggleStatus'])->name('reagents.toggle-status');

        Route::get('low-stock', [LowStockController::class , 'dashboard'])->name('low-stock.dashboard');
        Route::get('low-stock/report', [LowStockController::class , 'report'])->name('low-stock.report');

        // ─── R20: Expiry Alert System ───────────
        Route::resource('reagents.batches', ReagentBatchController::class)->except(['index', 'show']);
        Route::get('expiry-alerts', [ExpiryAlertController::class , 'dashboard'])->name('expiry-alerts.dashboard');
        Route::get('expiry-alerts/report', [ExpiryAlertController::class , 'report'])->name('expiry-alerts.report');

        // ─── R18: Stock Movements (Usage & Adjustments) ───────────
        Route::get('stock-movements', [StockMovementController::class , 'index'])->name('stock-movements.index');
        Route::post('reagents/{reagent}/batches/{batch}/usage', [StockMovementController::class , 'storeUsage'])->name('reagents.batches.usage');
        Route::post('reagents/{reagent}/batches/{batch}/adjust', [StockMovementController::class , 'storeAdjustment'])->name('reagents.batches.adjust');

        // Legacy inventory route redirect
        Route::get('/inventory', function () {
            return redirect()->route('reagents.index');
        }
        )->name('inventory');

        Route::get('/settings', function () {
            return view('settings');
        }
        )->name('settings');
    });
