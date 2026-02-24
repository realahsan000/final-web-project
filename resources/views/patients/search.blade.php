@extends('layouts.app')

@section('title', 'Patient Search')
@section('breadcrumb', 'Home / Patient Search')

@section('content')
    <div class="page-header">
        <div>
            <h2>Patient Smart Search</h2>
            <p>Search patients by MR Number, Name, or Phone Number</p>
        </div>
    </div>

    {{-- Search Card --}}
    <div class="card" style="margin-bottom:24px">
        <div class="card-body">
            <form id="searchForm" method="GET" action="{{ route('patient.search.results') }}" autocomplete="off">
                <div style="display:flex;gap:12px;align-items:flex-end">
                    <div style="flex:1">
                        <label class="form-label" style="margin-bottom:6px;display:block;font-weight:600;color:var(--gray-300)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:text-bottom;margin-right:4px">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            Search Patient
                        </label>
                        <input type="text"
                               id="searchInput"
                               name="q"
                               class="form-input"
                               placeholder="Enter MR Number, Patient Name, or Phone Number…"
                               value="{{ $term ?? '' }}"
                               style="width:100%;height:46px;font-size:15px"
                               autofocus>
                    </div>
                    <button type="submit" class="btn btn-primary" style="height:46px;padding:0 28px;font-size:15px">
                        Search
                    </button>
                    @if (!empty($term))
                        <a href="{{ route('patient.search') }}" class="btn btn-outline" style="height:46px;padding:0 20px;font-size:15px">
                            Clear
                        </a>
                    @endif
                </div>
            </form>

            {{-- Search Hints --}}
            <div style="margin-top:12px;display:flex;gap:16px;flex-wrap:wrap">
                <span style="font-size:12px;color:var(--gray-400);background:var(--gray-700);padding:4px 10px;border-radius:6px">
                    MR# — <code style="color:var(--primary-400)">LAB-2026-00012</code>
                </span>
                <span style="font-size:12px;color:var(--gray-400);background:var(--gray-700);padding:4px 10px;border-radius:6px">
                    Name — <code style="color:var(--primary-400)">Ahmad</code>
                </span>
                <span style="font-size:12px;color:var(--gray-400);background:var(--gray-700);padding:4px 10px;border-radius:6px">
                    Phone — <code style="color:var(--primary-400)">0301</code>
                </span>
            </div>
        </div>
    </div>

    {{-- Results Container --}}
    <div id="searchResults">
        @if (isset($patients))
            @include('patients._search_results', ['patients' => $patients, 'term' => $term])
        @else
            <div class="card">
                <div class="card-body" style="text-align:center;padding:60px;color:var(--gray-400)">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:12px;opacity:0.4">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <p style="font-size:15px;margin:0">Enter MR Number, Name, or Phone to search patients</p>
                </div>
            </div>
        @endif
    </div>

    {{-- Pagination Container --}}
    <div id="searchPagination">
        @if (isset($patients) && $patients->hasPages())
            @include('patients._search_pagination', ['patients' => $patients])
        @endif
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input     = document.getElementById('searchInput');
    const results   = document.getElementById('searchResults');
    const paginDiv  = document.getElementById('searchPagination');
    let debounce    = null;

    if (!input) return;

    input.addEventListener('input', function () {
        clearTimeout(debounce);
        const q = this.value.trim();

        if (q.length < 2) {
            // Reset to empty state
            results.innerHTML = `
                <div class="card">
                    <div class="card-body" style="text-align:center;padding:60px;color:var(--gray-400)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:12px;opacity:0.4">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <p style="font-size:15px;margin:0">Type at least 2 characters to search</p>
                    </div>
                </div>`;
            paginDiv.innerHTML = '';
            return;
        }

        debounce = setTimeout(function () {
            // Show loading state
            results.innerHTML = `
                <div class="card">
                    <div class="card-body" style="text-align:center;padding:40px;color:var(--gray-400)">
                        <p style="font-size:15px;margin:0">Searching…</p>
                    </div>
                </div>`;

            fetch(`{{ route('patient.search.results') }}?q=${encodeURIComponent(q)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(r => r.json())
            .then(data => {
                results.innerHTML   = data.html;
                paginDiv.innerHTML  = data.pagination || '';
            })
            .catch(() => {
                results.innerHTML = `
                    <div class="card">
                        <div class="card-body" style="text-align:center;padding:40px;color:var(--danger-400)">
                            <p style="font-size:15px;margin:0">Search failed. Please try again.</p>
                        </div>
                    </div>`;
            });
        }, 350);
    });
});
</script>
@endsection
