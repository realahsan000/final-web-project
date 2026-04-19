@extends('layouts.app')

@section('title', 'Doctors')
@section('breadcrumb', 'Home / Doctors')

@section('content')
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
        <div>
            <h2>Doctor Management</h2>
            <p>Manage referring doctors and their commission settings.</p>
        </div>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Add Doctor
        </a>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Search --}}
    <form method="GET" action="{{ route('doctors.index') }}" style="margin-bottom:1.5rem">
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap">
            <input type="text" name="search" class="form-input" placeholder="Search by name or phone…"
                   value="{{ request('search') }}" style="max-width:350px">
            <button type="submit" class="btn btn-primary" style="padding:0.5rem 1.25rem">Search</button>
            @if(request('search'))
                <a href="{{ route('doctors.index') }}" class="btn btn-outline" style="padding:0.5rem 1.25rem">Clear</a>
            @endif
        </div>
    </form>

    {{-- Doctors Table --}}
    <div class="card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="width:50px">Photo</th>
                        <th>Doctor Name</th>
                        <th>Phone</th>
                        <th style="width:70px;text-align:center">Shortcut</th>
                        <th>Commission Type</th>
                        <th>Commission Value</th>
                        <th>Status</th>
                        <th style="text-align:center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($doctors as $doctor)
                        <tr>
                            <td>{{ $doctor->id }}</td>
                            <td>
                                <div style="width:40px; height:40px; border-radius:50%; background:#f3f4f6; border:1px solid #e5e7eb; display:flex; align-items:center; justify-content:center; overflow:hidden">
                                    @if($doctor->photo_path)
                                        <img src="{{ asset('storage/' . $doctor->photo_path) }}" alt="Dr" style="width:100%; height:100%; object-fit:cover">
                                    @else
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    @endif
                                </div>
                            </td>
                            <td style="font-weight:600">{{ $doctor->doctor_name }}</td>
                            <td>{{ $doctor->phone ?? '—' }}</td>
                            <td style="text-align:center">
                                @if($doctor->shortcut_id)
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#0d9488,#0f766e);color:#fff;font-weight:800;font-size:12px;box-shadow:0 2px 4px rgba(13,148,136,0.25)">{{ $doctor->shortcut_id }}</span>
                                @else
                                    <span style="color:#94a3b8">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $doctor->commission_type === 'percentage' ? 'badge-info' : 'badge-warning' }}">
                                    {{ ucfirst($doctor->commission_type) }}
                                </span>
                            </td>
                            <td style="font-weight:600">
                                @if($doctor->commission_type === 'percentage')
                                    {{ $doctor->commission_value }}%
                                @else
                                    ₨ {{ number_format($doctor->commission_value, 0) }}
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $doctor->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($doctor->status) }}
                                </span>
                            </td>
                            <td style="text-align:center">
                                <div style="display:flex;gap:0.5rem;justify-content:center">
                                    <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-outline" style="padding:0.35rem 0.75rem;font-size:0.8rem">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" onsubmit="return confirm('Delete this doctor?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline" style="padding:0.35rem 0.75rem;font-size:0.8rem;border-color:#ef4444;color:#ef4444">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:2rem;color:var(--text-secondary)">
                                No doctors found. <a href="{{ route('doctors.create') }}">Add the first doctor</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($doctors->hasPages())
        <div style="margin-top:1.5rem;display:flex;justify-content:center">
            {{ $doctors->links() }}
        </div>
    @endif
@endsection
