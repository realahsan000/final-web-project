<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\LabReport;
use App\Models\PatientNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PatientPortalController extends Controller
{
    /**
     * Get the authenticated patient.
     */
    protected function patient()
    {
        return Auth::guard('patient')->user();
    }

    // ─── Dashboard ─────────────────────────────────────────

    /**
     * Display the patient dashboard.
     */
    public function dashboard()
    {
        $patient = $this->patient();

        // Recent completed reports (last 5)
        $recentReports = $patient->labReports()
            ->where('status', LabReport::STATUS_COMPLETED)
            ->orderByDesc('report_date')
            ->limit(5)
            ->get();

        // Upcoming appointments
        $upcomingAppointments = $patient->appointments()
            ->upcoming()
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(5)
            ->get();

        // Recent notifications
        $recentNotifications = $patient->notifications()
            ->recent()
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $unreadCount = $patient->notifications()->unread()->count();

        // Stats
        $totalReports      = $patient->labReports()->where('status', LabReport::STATUS_COMPLETED)->count();
        $totalAppointments = $patient->appointments()->count();
        $pendingAppts      = $patient->appointments()->where('status', Appointment::STATUS_PENDING)->count();

        return view('patient.dashboard', compact(
            'patient',
            'recentReports',
            'upcomingAppointments',
            'recentNotifications',
            'unreadCount',
            'totalReports',
            'totalAppointments',
            'pendingAppts'
        ));
    }

    // ─── Reports ───────────────────────────────────────────

    /**
     * Display the patient's lab reports.
     */
    public function reports()
    {
        $patient = $this->patient();

        $reports = $patient->labReports()
            ->where('status', LabReport::STATUS_COMPLETED)
            ->orderByDesc('report_date')
            ->paginate(15);

        return view('patient.reports', compact('patient', 'reports'));
    }

    /**
     * Download a report PDF. Only completed reports belonging to this patient.
     */
    public function downloadReport(int $id)
    {
        $patient = $this->patient();

        $report = $patient->labReports()
            ->where('id', $id)
            ->where('status', LabReport::STATUS_COMPLETED)
            ->firstOrFail();

        // Check if PDF file exists on the public disk (where ReportPdfController stores it)
        if (empty($report->pdf_file_path) || ! Storage::disk('public')->exists($report->pdf_file_path)) {
            return back()->with('error', 'Report PDF is not available yet. Please contact the lab.');
        }

        return Storage::disk('public')->download(
            $report->pdf_file_path,
            "Report-{$report->report_number}.pdf"
        );
    }

    // ─── Appointments ──────────────────────────────────────

    /**
     * Display the patient's appointments.
     */
    public function appointments(Request $request)
    {
        $patient = $this->patient();

        $query = $patient->appointments()->orderByDesc('appointment_date')->orderByDesc('appointment_time');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by period
        if ($request->input('period') === 'upcoming') {
            $query->upcoming();
        } elseif ($request->input('period') === 'past') {
            $query->where('appointment_date', '<', now()->toDateString());
        }

        $appointments = $query->paginate(15);

        return view('patient.appointments', compact('patient', 'appointments'));
    }

    // ─── Profile ───────────────────────────────────────────

    /**
     * Display the patient's profile.
     */
    public function profile()
    {
        $patient = $this->patient();

        return view('patient.profile', compact('patient'));
    }

    /**
     * Update the patient's profile.
     */
    public function updateProfile(Request $request)
    {
        $patient = $this->patient();

        $request->validate([
            'phone'            => 'required|string|min:10|max:20',
            'email'            => 'required|email|max:255',
            'address'          => 'nullable|string|max:500',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password'     => 'nullable|string|min:8|confirmed',
        ]);

        // Check email uniqueness for portal-enabled patients
        $emailExists = \App\Models\Patient::where('email', $request->email)
            ->where('portal_enabled', true)
            ->where('id', '!=', $patient->id)
            ->exists();

        if ($emailExists) {
            return back()->withErrors(['email' => 'This email is already in use by another account.']);
        }

        // Update basic profile
        $patient->phone   = $request->phone;
        $patient->email   = $request->email;
        $patient->address = $request->address;

        // Update password if provided
        if ($request->filled('new_password')) {
            if (! Hash::check($request->current_password, $patient->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $patient->password = $request->new_password; // auto-hashed via cast
        }

        $patient->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    // ─── Notifications ─────────────────────────────────────

    /**
     * Mark a notification as read.
     */
    public function markNotificationRead(int $id)
    {
        $patient = $this->patient();

        $notification = $patient->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }
}
