@extends('layouts.app')

@section('title', 'Database Backups')
@section('breadcrumb', 'Home / Admin / Backups')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Database Backups</h2>
            <p>Create, download, restore, and manage database backups</p>
        </div>
        <div style="display:flex;gap:8px">
            <form method="POST" action="{{ route('admin.backups.create') }}" onsubmit="return confirm('Are you sure you want to create a new database backup?')">
                @csrf
                <button type="submit" class="btn btn-primary" style="display:flex;align-items:center;gap:6px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Create Backup
                </button>
            </form>
        </div>
    </div>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $totalBackups }}</span>
                <span class="stat-label">Total Backups</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $successfulBackups }}</span>
                <span class="stat-label">Successful</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple" style="background:rgba(139,92,246,0.1)">
                <svg viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $lastBackup ? $lastBackup->created_at->format('M d, H:i') : '—' }}</span>
                <span class="stat-label">Last Backup</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <div class="stat-body">
                @php
                    $totalSizeMB = $totalSize > 0 ? number_format($totalSize / 1048576, 2) : '0';
                @endphp
                <span class="stat-value">{{ $totalSizeMB }} MB</span>
                <span class="stat-label">Total Size</span>
            </div>
        </div>
    </div>

    {{-- Backup Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Backup History</h3>
            <div style="font-size:13px;color:var(--gray-500)">
                Retention policy: Last 7 backups are kept automatically
            </div>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>File Size</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Created At</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $backup)
                            <tr style="{{ $backup->status === 'failed' ? 'background:rgba(239,68,68,0.05)' : '' }}">
                                <td>
                                    <div style="display:flex;align-items:center;gap:6px">
                                        @if($backup->status === 'success')
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        @else
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                        @endif
                                        <strong>{{ $backup->file_name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $backup->formatted_size }}</td>
                                <td>
                                    @if($backup->status === 'success')
                                        <span class="status completed">Success</span>
                                    @else
                                        <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Failed</span>
                                    @endif
                                </td>
                                <td>{{ $backup->creator->name ?? '—' }}</td>
                                <td style="font-size:12px;color:var(--gray-500)">{{ $backup->created_at->format('M d, Y H:i:s') }}</td>
                                <td style="font-size:12px;color:var(--gray-500);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $backup->notes }}">{{ $backup->notes ?? '—' }}</td>
                                <td>
                                    <div style="display:flex;gap:4px;flex-wrap:wrap">
                                        @if($backup->status === 'success')
                                            <a href="{{ route('admin.backups.download', $backup) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px;display:flex;align-items:center;gap:4px">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                                Download
                                            </a>
                                            <form method="POST" action="{{ route('admin.backups.restore', $backup) }}" onsubmit="return confirm('⚠ WARNING: This will overwrite the current database with this backup.\n\nBackup: {{ $backup->file_name }}\nCreated: {{ $backup->created_at->format('M d, Y H:i') }}\n\nAre you absolutely sure you want to proceed?')" style="display:inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:12px;color:#f59e0b;border-color:#fcd34d;display:flex;align-items:center;gap:4px">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                                    Restore
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.backups.destroy', $backup) }}" onsubmit="return confirm('Delete backup {{ $backup->file_name }}? This cannot be undone.')" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:12px;color:#ef4444;border-color:#fca5a5;display:flex;align-items:center;gap:4px">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:40px">No backups found. Create your first backup using the button above.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($backups->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center">
            {{ $backups->links() }}
        </div>
    @endif

    {{-- Info Card --}}
    <div class="card" style="margin-top:16px">
        <div class="card-body" style="padding:16px">
            <div style="display:flex;align-items:flex-start;gap:12px">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div style="font-size:13px;color:var(--gray-600);line-height:1.6">
                    <strong style="color:var(--gray-700)">Backup Information</strong><br>
                    • Backups are stored as SQL dump files in <code>storage/app/backups/</code><br>
                    • Automated backups run daily at <strong>2:00 AM</strong> via Laravel Scheduler<br>
                    • Retention policy: only the last <strong>7 successful backups</strong> are kept<br>
                    • <strong>Restore</strong> will overwrite the current database — use with caution<br>
                    • Run <code>php artisan backup:run</code> to create a backup from the command line
                </div>
            </div>
        </div>
    </div>
@endsection
