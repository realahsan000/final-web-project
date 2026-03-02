@extends('layouts.app')

@section('title', 'Review Expense')
@section('breadcrumb', 'Expenses / Details')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2>Expense Review: {{ $expense->title }}</h2>
        <p>Logged by {{ $expense->creator?->name ?? 'System' }} on {{ $expense->created_at?->format('M d, Y') }}</p>
    </div>
    
    <div style="display:flex; gap:12px;">
        <a href="{{ route('expenses.index') }}" class="btn btn-outline">← Back to Ledger</a>
    </div>
</div>

<div class="grid-2">
    <!-- Expense Information -->
    <div class="card">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
            <h3>Overview</h3>
            @if($expense->status === 'Approved')
                <span class="badge" style="background:#dcfce7; color:#166534; padding:6px 12px; border-radius:4px;">{{ $expense->status }}</span>
            @elseif($expense->status === 'Pending')
                <span class="badge" style="background:#fef9c3; color:#854d0e; padding:6px 12px; border-radius:4px;">Awaiting Approval</span>
            @else
                <span class="badge" style="background:#fee2e2; color:#991b1b; padding:6px 12px; border-radius:4px;">{{ $expense->status }}</span>
            @endif
        </div>
        <div class="card-body">
            <h1 style="color:var(--primary); margin-bottom:24px; font-size:32px;">₨ {{ number_format($expense->amount, 2) }}</h1>
            
            <table style="width:100%; text-align:left; border-collapse:collapse;">
                <tr style="border-bottom:1px solid #eee;">
                    <th style="padding:12px 0; color:var(--gray-600);">Category</th>
                    <td style="padding:12px 0; text-align:right;"><strong>{{ $expense->category?->name ?? 'N/A' }}</strong></td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <th style="padding:12px 0; color:var(--gray-600);">Payment Method</th>
                    <td style="padding:12px 0; text-align:right;">{{ $expense->payment_method }}</td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <th style="padding:12px 0; color:var(--gray-600);">Incurred On</th>
                    <td style="padding:12px 0; text-align:right;">{{ $expense->expense_date->format('M d, Y') }}</td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <th style="padding:12px 0; color:var(--gray-600);">Vendor / Payee</th>
                    <td style="padding:12px 0; text-align:right;">{{ $expense->vendor ?: 'Not Specified' }}</td>
                </tr>
                <tr>
                    <th style="padding:12px 0; color:var(--gray-600);">Reference Number</th>
                    <td style="padding:12px 0; text-align:right;">{{ $expense->reference_number ?: 'Not Specified' }}</td>
                </tr>
            </table>

            @if($expense->description)
                <div style="margin-top:24px; padding:16px; background:#f8fafc; border-radius:8px;">
                    <h4 style="margin-bottom:8px; font-size:14px; color:var(--gray-600);">Description Notes</h4>
                    <p style="margin:0; font-size:14px; line-height:1.5;">{{ $expense->description }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Admin & Attachments -->
    <div>
        <!-- Approval Workflow Panel -->
        @if($expense->status === 'Pending' && optional(auth()->user()->role)->name === 'Admin')
            <div class="card" style="margin-bottom:24px; border:2px solid #fef08a;">
                <div class="card-header" style="background:#fef9c3;">
                    <h3 style="color:#854d0e;">⚠️ Admin Approval Required</h3>
                </div>
                <div class="card-body">
                    <p style="margin-bottom:16px; font-size:14px;">This expense exceeds the active automated threshold limit and requires administrative clearance to be officially recognized in financial reporting.</p>
                    
                    <div style="display:flex; gap:12px;">
                        <form action="{{ route('expenses.approve', $expense) }}" method="POST" style="flex:1;">
                            @csrf
                            <button type="submit" class="btn" style="width:100%; background:#16a34a; color:white;">✓ Approve Entry</button>
                        </form>
                        <form action="{{ route('expenses.reject', $expense) }}" method="POST" style="flex:1;">
                            @csrf
                            <button type="submit" class="btn" style="width:100%; background:#dc2626; color:white;">× Reject</button>
                        </form>
                    </div>
                </div>
            </div>
        @elseif($expense->status !== 'Pending')
             <div class="card" style="margin-bottom:24px;">
                <div class="card-header">
                    <h3>Audit Trail</h3>
                </div>
                <div class="card-body">
                    <p>Status: <strong>{{ $expense->status }}</strong></p>
                    @if($expense->approved_by)
                        <p style="margin-top:8px; font-size:14px; color:var(--gray-600);">
                            Actioned by: <strong>{{ $expense->approver->name ?? 'Unknown Admin' }}</strong><br>
                            Actioned at: {{ $expense->approved_at->format('M d, Y h:i A') }}
                        </p>
                    @else
                        <p style="margin-top:8px; font-size:14px; color:var(--gray-600);">
                            Auto-approved by system threshold at {{ $expense->created_at?->format('h:i A') }}
                        </p>
                    @endif
                </div>
             </div>
        @endif

        <!-- Attachments Viewer -->
        <div class="card">
            <div class="card-header">
                <h3>Attached Proofs</h3>
            </div>
            <div class="card-body">
                @if($expense->attachments->count() > 0)
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        @foreach($expense->attachments as $attachment)
                            <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" style="display:flex; align-items:center; padding:12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; text-decoration:none; color:var(--gray-800);">
                                <span style="font-size:24px; margin-right:12px;">📄</span>
                                <div style="flex:1;">
                                    <h4 style="margin:0; font-size:14px;">{{ $attachment->file_name }}</h4>
                                    <span style="font-size:12px; color:var(--gray-500);">Document Proof</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center; padding:32px 0; color:var(--gray-500);">
                        No proofs or receipts attached to this expense claim.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
