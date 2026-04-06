<?php

namespace App\Http\Controllers;

use App\Models\SmsNotification;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsNotificationController extends Controller
{
    public function __construct(
        protected SmsService $smsService,
    ) {}

    /**
     * Display a paginated list of all SMS logs.
     */
    public function index(Request $request): View
    {
        $query = SmsNotification::with('patient')
            ->orderByDesc('created_at');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Search by patient name or phone
        if ($request->filled('search')) {
            $term = $request->input('search');
            $query->where(function ($q) use ($term) {
                $q->where('phone_number', 'like', "%{$term}%")
                  ->orWhereHas('patient', function ($pq) use ($term) {
                      $pq->where('name', 'like', "%{$term}%")
                         ->orWhere('mr_number', 'like', "%{$term}%");
                  });
            });
        }

        $notifications = $query->paginate(15)->withQueryString();

        // Stats
        $totalCount   = SmsNotification::count();
        $sentCount    = SmsNotification::where('status', SmsNotification::STATUS_SENT)->count();
        $failedCount  = SmsNotification::where('status', SmsNotification::STATUS_FAILED)->count();
        $pendingCount = SmsNotification::where('status', SmsNotification::STATUS_PENDING)->count();

        // ─── Today's Lab Reports SMS Tracker ───
        $todaysReportsQuery = \App\Models\LabReport::whereDate('created_at', now()->toDateString())
            ->with(['patient']);

        if ($request->filled('search')) {
            $term = $request->input('search');
            $todaysReportsQuery->whereHas('patient', function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('mr_number', 'like', "%{$term}%");
            });
        }
        $todaysReports = $todaysReportsQuery->orderByDesc('created_at')->get();

        return view('sms-notifications.index', compact(
            'notifications',
            'todaysReports',
            'totalCount',
            'sentCount',
            'failedCount',
            'pendingCount',
        ));
    }

    /**
     * Display the details of a specific SMS notification.
     */
    public function show(SmsNotification $smsNotification): View
    {
        $smsNotification->load('patient');

        return view('sms-notifications.show', compact('smsNotification'));
    }

    /**
     * Resend a failed SMS notification.
     */
    public function resend(SmsNotification $smsNotification): RedirectResponse
    {
        if (! $smsNotification->isFailed() && ! $smsNotification->isPending()) {
            return redirect()
                ->route('admin.sms-notifications.index')
                ->with('info', 'Only failed or pending SMS messages can be resent.');
        }

        $this->smsService->resend($smsNotification);

        $status = $smsNotification->fresh()->isSent() ? 'success' : 'error';
        $message = $smsNotification->fresh()->isSent()
            ? 'SMS resent successfully.'
            : 'SMS resend failed. Check provider response for details.';

        return redirect()
            ->route('admin.sms-notifications.index')
            ->with($status, $message);
    }

    /**
     * Delete an SMS log record.
     */
    public function destroy(SmsNotification $smsNotification): RedirectResponse
    {
        $smsNotification->delete();

        return redirect()
            ->route('admin.sms-notifications.index')
            ->with('success', 'SMS log deleted successfully.');
    }
}
