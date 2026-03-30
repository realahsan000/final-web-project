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
                    <div style="flex:1; position:relative;">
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
                               autocomplete="off"
                               autofocus>
                        
                        {{-- Autocomplete Dropdown --}}
                        <ul id="autocompleteResults" class="autocomplete-dropdown" style="display:none; position:absolute; top:100%; left:0; width:100%; background:#fff; border:1px solid var(--gray-200); border-radius:6px; box-shadow:0 4px 12px rgba(0,0,0,0.1); padding:0; margin:4px 0 0 0; list-style:none; z-index:1000; max-height:300px; overflow-y:auto;">
                        </ul>
                    </div>
                    
                    <div style="width:160px;">
                        <label class="form-label" style="margin-bottom:6px;display:block;font-weight:600;color:var(--gray-300)">From Date</label>
                        <input type="date" id="dateFrom" name="date_from" class="form-input" value="{{ request('date_from') }}" style="width:100%;height:46px;font-size:14px">
                    </div>
                    
                    <div style="width:160px;">
                        <label class="form-label" style="margin-bottom:6px;display:block;font-weight:600;color:var(--gray-300)">To Date</label>
                        <input type="date" id="dateTo" name="date_to" class="form-input" value="{{ request('date_to') }}" style="width:100%;height:46px;font-size:14px">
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
                <span onclick="document.getElementById('searchInput').value='LAB-2026-00012'; document.getElementById('searchForm').submit();" style="font-size:12px;color:var(--gray-400);background:var(--gray-700);padding:4px 10px;border-radius:6px;cursor:pointer;">
                    MR# — <code style="color:var(--primary-400)">LAB-2026-00012</code>
                </span>
                <span onclick="document.getElementById('searchInput').value='Ahmad'; document.getElementById('searchForm').submit();" style="font-size:12px;color:var(--gray-400);background:var(--gray-700);padding:4px 10px;border-radius:6px;cursor:pointer;">
                    Name — <code style="color:var(--primary-400)">Ahmad</code>
                </span>
                <span onclick="document.getElementById('searchInput').value='0301'; document.getElementById('searchForm').submit();" style="font-size:12px;color:var(--gray-400);background:var(--gray-700);padding:4px 10px;border-radius:6px;cursor:pointer;">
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
<style>
    .autocomplete-item { padding: 10px 16px; cursor: pointer; border-bottom: 1px solid var(--gray-100); display: flex; flex-direction: column; }
    .autocomplete-item:last-child { border-bottom: none; }
    .autocomplete-item:hover { background-color: var(--gray-50); }
    .ac-name { font-weight: 600; color: var(--gray-800); font-size: 14px; }
    .ac-details { display: flex; gap: 12px; font-size: 12px; color: var(--gray-500); margin-top: 2px; }
    .ac-badge { background: var(--primary-50); color: var(--primary-700); padding: 2px 6px; border-radius: 4px; font-weight: 500; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input       = document.getElementById('searchInput');
    const autoResults = document.getElementById('autocompleteResults');
    const results     = document.getElementById('searchResults');
    const paginDiv    = document.getElementById('searchPagination');
    const dateFromInput = document.getElementById('dateFrom');
    const dateToInput   = document.getElementById('dateTo');
    let debounce      = null;

    if (!input) return;

    function triggerSearch() {
        clearTimeout(debounce);
        const q = input.value.trim();
        const dFrom = dateFromInput.value;
        const dTo   = dateToInput.value;

        if (q.length < 1 && !dFrom && !dTo) {
            autoResults.style.display = 'none';
            // Reset to empty state
            results.innerHTML = `
                <div class="card">
                    <div class="card-body" style="text-align:center;padding:60px;color:var(--gray-400)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:12px;opacity:0.4">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <p style="font-size:15px;margin:0">Type at least 1 character to search</p>
                    </div>
                </div>`;
            paginDiv.innerHTML = '';
            return;
        }

        debounce = setTimeout(function () {
            // Fetch Autocomplete Dropdown (only based on search query, not dates)
            if (q.length >= 1) {
                fetch(`{{ route('patient.search.autocomplete') }}?q=${encodeURIComponent(q)}`)
                    .then(r => r.json())
                    .then(patients => {
                    if (patients.length > 0) {
                        autoResults.innerHTML = '';
                        patients.forEach(p => {
                            const li = document.createElement('li');
                            li.className = 'autocomplete-item';
                            li.innerHTML = `
                                <div class="ac-name">${p.name}</div>
                                <div class="ac-details">
                                    <span class="ac-badge">${p.mr_number}</span>
                                    <span>📞 ${p.phone || 'N/A'}</span>
                                </div>
                            `;
                            // On click, autofill the input and submit the main search
                            li.addEventListener('click', function() {
                                input.value = p.mr_number;
                                autoResults.style.display = 'none';
                                document.getElementById('searchForm').submit();
                            });
                            autoResults.appendChild(li);
                        });
                        autoResults.style.display = 'block';
                    } else {
                        autoResults.style.display = 'none';
                    }
                });
            } else {
                autoResults.style.display = 'none';
            }

            // Fetch Main Table Results (Simultaneously)
            // Show loading state
            results.innerHTML = `
                <div class="card">
                    <div class="card-body" style="text-align:center;padding:40px;color:var(--gray-400)">
                        <p style="font-size:15px;margin:0">Searching…</p>
                    </div>
                </div>`;

            let fetchUrl = `{{ route('patient.search.results') }}?q=${encodeURIComponent(q)}`;
            if (dFrom) fetchUrl += `&date_from=${encodeURIComponent(dFrom)}`;
            if (dTo) fetchUrl += `&date_to=${encodeURIComponent(dTo)}`;

            fetch(fetchUrl, {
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
    }

    input.addEventListener('input', triggerSearch);
    dateFromInput.addEventListener('change', triggerSearch);
    dateToInput.addEventListener('change', triggerSearch);

    // Hide autocomplete when clicking outside
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !autoResults.contains(e.target)) {
            autoResults.style.display = 'none';
        }
    });
});
</script>
@endsection
