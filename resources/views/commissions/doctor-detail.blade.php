@extends('layouts.app')

@section('title', 'Doctor Commission Detail')
@section('breadcrumb', 'Home / Commissions / ' . $doctor->doctor_name)

@section('content')
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:center;">
        <div>
            <h2 style="font-weight:800;color:#1e293b;margin:0">{{ $doctor->doctor_name }}</h2>
            <p style="color:#64748b;margin:5px 0 0 0">Commission ID: #DOC-{{ $doctor->id }} | Phone: {{ $doctor->phone ?? 'N/A' }}</p>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="{{ route('commissions.receipt', ['doctor' => $doctor->id] + request()->query()) }}" target="_blank" class="btn btn-outline" style="border-color:#e2e8f0;background:#fff;display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print Receipt
            </a>
            <a href="{{ route('commissions.index') }}" class="btn btn-outline" style="background:#e5e7eb;border:none;">Back to List</a>
        </div>
    </div>

    {{-- Stats Summary --}}
    <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:20px;margin-bottom:30px">
        <div class="stat-card-premium" style="background:var(--accent-dark);color:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 15px rgba(13, 148, 136, 0.2)">
            <span style="font-size:12px;text-transform:uppercase;font-weight:600;opacity:0.8">Total Patients</span>
            <h2 style="margin:5px 0 0 0;font-size:24px">{{ $summary['total_patients'] }}</h2>
        </div>
        <div class="stat-card-premium" style="background:#10b981;color:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 15px rgba(16, 185, 129, 0.2)">
            <span style="font-size:12px;text-transform:uppercase;font-weight:600;opacity:0.8">Total Invoice Amount</span>
            <h2 style="margin:5px 0 0 0;font-size:24px">₨ {{ number_format($summary['total_invoice_amount'], 0) }}</h2>
        </div>
        <div class="stat-card-premium" style="background:#f59e0b;color:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 15px rgba(245, 158, 11, 0.2)">
            <span style="font-size:12px;text-transform:uppercase;font-weight:600;opacity:0.8">Total Commission</span>
            <h2 style="margin:5px 0 0 0;font-size:24px">₨ {{ number_format($summary['total_commission'], 0) }}</h2>
        </div>
        <div class="stat-card-premium" style="background:var(--accent);color:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 15px rgba(13, 148, 136, 0.2)">
            <span style="font-size:12px;text-transform:uppercase;font-weight:600;opacity:0.8">Pending Commission</span>
            <h2 style="margin:5px 0 0 0;font-size:24px">₨ {{ number_format($summary['pending_commission'], 0) }}</h2>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="card" style="margin-bottom:25px;border-radius:12px;overflow:hidden">
        <div class="card-header" style="background:#f8fafc;padding:15px 20px;border-bottom:1px solid #e2e8f0"><h3 style="margin:0;font-size:16px;font-weight:700">Filter Ledger</h3></div>
        <div class="card-body" style="padding:20px">
            <form method="GET" action="{{ route('commissions.doctor-detail', $doctor) }}">
                <div style="display:grid;grid-template-columns: repeat(4, 1fr);gap:20px;align-items:end">
                    <div class="form-group" style="margin:0">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-input" value="{{ request('date_from') }}">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-input" value="{{ request('date_to') }}">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary" style="width:100%">Filter Ledger</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Patient Ledger --}}
    <div class="card" style="border-radius:12px;overflow:hidden">
        <div class="table-wrapper">
            <table class="data-table">
                <thead style="background:#f8fafc">
                    <tr>
                        <th>Date</th>
                        <th>Patient Name</th>
                        <th>MR Number</th>
                        <th>Invoice #</th>
                        <th style="text-align:right">Bill Amount</th>
                        <th style="text-align:right">Commission</th>
                        <th>Status</th>
                        <th style="text-align:center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($commissions as $comm)
                        <tr>
                            <td>{{ $comm->created_at->format('d M Y') }}</td>
                            <td style="font-weight:600">{{ $comm->patient->name ?? '—' }}</td>
                            <td style="color:#64748b">{{ $comm->patient->mr_number ?? '—' }}</td>
                            <td>
                                @if($comm->invoice)
                                    <span style="font-family:monospace;font-weight:600;color:var(--accent-dark)">{{ $comm->invoice->invoice_number }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td style="text-align:right">₨ {{ number_format($comm->invoice_amount, 0) }}</td>
                            <td style="text-align:right;font-weight:700;color:#10b981">₨ {{ number_format($comm->commission_amount, 0) }}</td>
                            <td>
                                <span class="status-badge {{ $comm->status == 'paid' ? 'badge-success' : 'badge-warning' }}" style="padding:4px 10px;border-radius:20px;font-size:11px">
                                    {{ ucfirst($comm->status) }}
                                </span>
                            </td>
                            <td style="text-align:center">
                                @if($comm->status == 'pending')
                                    <form method="POST" action="{{ route('commissions.pay', $comm) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-primary btn-sm" style="padding:2px 10px;font-size:11px">Mark Paid</button>
                                    </form>
                                @else
                                    <span style="color:#10b981;font-size:12px;font-weight:600">✓ Paid</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:40px;color:#94a3b8">No patient records found for the selected period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($commissions->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center">
            {{ $commissions->links() }}
        </div>
    @endif
@endsection
