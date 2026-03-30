@extends('layouts.app')

@section('title', 'Commission Report')
@section('breadcrumb', 'Home / Commissions')

@section('content')
    <div class="page-header">
        <h2>Doctor Commission Report</h2>
        <p>View and manage doctor commissions from referred patients.</p>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem">
        <div class="stat-card" style="background:var(--card-bg,#fff);border-radius:12px;padding:1.25rem;border:1px solid var(--border,#e5e7eb)">
            <div style="color:var(--text-secondary);font-size:0.8rem;margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.5px">Total Doctors</div>
            <div style="font-size:1.75rem;font-weight:700;color:var(--primary,#6366f1)">{{ $totalDoctors }}</div>
        </div>
        <div class="stat-card" style="background:var(--card-bg,#fff);border-radius:12px;padding:1.25rem;border:1px solid var(--border,#e5e7eb)">
            <div style="color:var(--text-secondary);font-size:0.8rem;margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.5px">Commission This Month</div>
            <div style="font-size:1.75rem;font-weight:700;color:#10b981">₨ {{ number_format($thisMonthCommission, 0) }}</div>
        </div>
        <div class="stat-card" style="background:var(--card-bg,#fff);border-radius:12px;padding:1.25rem;border:1px solid var(--border,#e5e7eb)">
            <div style="color:var(--text-secondary);font-size:0.8rem;margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.5px">Pending Payments</div>
            <div style="font-size:1.75rem;font-weight:700;color:#f59e0b">₨ {{ number_format($pendingPayments, 0) }}</div>
        </div>
        <div class="stat-card" style="background:var(--card-bg,#fff);border-radius:12px;padding:1.25rem;border:1px solid var(--border,#e5e7eb)">
            <div style="color:var(--text-secondary);font-size:0.8rem;margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.5px">Referred Patients</div>
            <div style="font-size:1.75rem;font-weight:700;color:var(--primary,#6366f1)">{{ $totalReferred }}</div>
        </div>
    </div>

    {{-- Filtered Summary Row --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1.5rem">
        <div style="background:linear-gradient(135deg,#6366f1 0%,#818cf8 100%);border-radius:12px;padding:1rem 1.25rem;color:#fff">
            <div style="font-size:0.75rem;opacity:0.8;margin-bottom:4px">Total Invoice Amount</div>
            <div style="font-size:1.25rem;font-weight:700">₨ {{ number_format($totalInvoiceAmount, 0) }}</div>
        </div>
        <div style="background:linear-gradient(135deg,#10b981 0%,#34d399 100%);border-radius:12px;padding:1rem 1.25rem;color:#fff">
            <div style="font-size:0.75rem;opacity:0.8;margin-bottom:4px">Total Commission</div>
            <div style="font-size:1.25rem;font-weight:700">₨ {{ number_format($totalCommission, 0) }}</div>
        </div>
        <div style="background:linear-gradient(135deg,#3b82f6 0%,#60a5fa 100%);border-radius:12px;padding:1rem 1.25rem;color:#fff">
            <div style="font-size:0.75rem;opacity:0.8;margin-bottom:4px">Paid Commission</div>
            <div style="font-size:1.25rem;font-weight:700">₨ {{ number_format($paidCommission, 0) }}</div>
        </div>
        <div style="background:linear-gradient(135deg,#f59e0b 0%,#fbbf24 100%);border-radius:12px;padding:1rem 1.25rem;color:#fff">
            <div style="font-size:0.75rem;opacity:0.8;margin-bottom:4px">Pending Commission</div>
            <div style="font-size:1.25rem;font-weight:700">₨ {{ number_format($pendingCommission, 0) }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:1.5rem">
        <div class="card-header"><h3>Filters</h3></div>
        <div class="card-body">
            <form method="GET" action="{{ route('commissions.index') }}">
                <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));gap:1rem;align-items:end">
                    {{-- Doctor --}}
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Doctor</label>
                        <select name="doctor_id" class="form-input form-select">
                            <option value="">All Doctors</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->doctor_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date From --}}
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-input" value="{{ request('date_from') }}">
                    </div>

                    {{-- Date To --}}
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-input" value="{{ request('date_to') }}">
                    </div>

                    {{-- Status --}}
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input form-select">
                            <option value="">All</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>

                    {{-- Actions --}}
                    <div style="display:flex;gap:0.5rem">
                        <button type="submit" class="btn btn-primary" style="padding:0.5rem 1.25rem">Apply</button>
                        <a href="{{ route('commissions.index') }}" class="btn btn-outline" style="padding:0.5rem 1rem">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Commission Table --}}
    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Doctor</th>
                        <th>Patient</th>
                        <th>Invoice #</th>
                        <th style="text-align:right">Invoice Amount</th>
                        <th style="text-align:right">Commission</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th style="text-align:center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($commissions as $comm)
                        <tr>
                            <td>{{ $comm->id }}</td>
                            <td style="font-weight:600">
                                <a href="{{ route('commissions.doctor-detail', $comm->doctor_id) }}" style="color:inherit;text-decoration:none" title="View Doctor Ledger">
                                    {{ $comm->doctor->doctor_name ?? '—' }}
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:4px;opacity:0.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 22 3 22 10"/><line x1="10" y1="14" x2="22" y2="2"/></svg>
                                </a>
                            </td>
                            <td>{{ $comm->patient->name ?? '—' }} <br><small style="color:var(--text-secondary)">{{ $comm->patient->mr_number ?? '' }}</small></td>
                            <td>
                                @if($comm->invoice)
                                    <a href="{{ route('invoices.show', $comm->invoice_id) }}" style="color:var(--primary,#6366f1);font-weight:500">
                                        {{ $comm->invoice->invoice_number }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td style="text-align:right">₨ {{ number_format($comm->invoice_amount, 0) }}</td>
                            <td style="text-align:right;font-weight:700;color:#10b981">₨ {{ number_format($comm->commission_amount, 0) }}</td>
                            <td>
                                <span class="status-badge {{ $comm->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                    {{ ucfirst($comm->status) }}
                                </span>
                                @if($comm->paid_at)
                                    <br><small style="color:var(--text-secondary)">{{ $comm->paid_at->format('d M Y') }}</small>
                                @endif
                            </td>
                            <td>{{ $comm->created_at->format('d M Y') }}</td>
                            <td style="text-align:center">
                                <div style="display:flex;gap:0.5rem;justify-content:center;align-items:center">
                                    @if($comm->isPending())
                                        <form method="POST" action="{{ route('commissions.pay', $comm) }}" onsubmit="return confirm('Mark this commission as paid?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-primary" style="padding:0.35rem 0.75rem;font-size:0.8rem">
                                                Mark Paid
                                            </button>
                                        </form>
                                    @else
                                        <span style="color:#10b981;font-weight:500;font-size:0.85rem">✓ Paid</span>
                                    @endif
                                    <a href="{{ route('commissions.doctor-detail', $comm->doctor_id) }}" class="btn btn-outline" style="padding:0.35rem 0.75rem;font-size:0.8rem" title="View Full Ledger">
                                        Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:2rem;color:var(--text-secondary)">
                                No commission records found. Commissions are generated automatically when invoices are created for patients with referring doctors.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($commissions->hasPages())
        <div style="margin-top:1.5rem;display:flex;justify-content:center">
            {{ $commissions->links() }}
        </div>
    @endif
@endsection
