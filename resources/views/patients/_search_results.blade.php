{{-- Partial: Search Results Table --}}
<div class="card">
    <div class="card-header">
        <h3>
            Search Results
            @if (!empty($term))
                <span style="font-size:13px;color:var(--gray-400);font-weight:400;margin-left:8px">
                    {{ $patients->total() }} patient{{ $patients->total() !== 1 ? 's' : '' }} found for "{{ $term }}"
                </span>
            @endif
        </h3>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>MR Number</th>
                        <th>Patient Name</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Recent Tests</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $patient)
                        <tr>
                            <td>
                                <strong
                                    @if (!empty($term) && strtolower($patient->mr_number) === strtolower($term))
                                        style="color:var(--success-400);background:rgba(52,211,153,0.1);padding:2px 8px;border-radius:4px"
                                    @endif
                                >
                                    {{ $patient->mr_number }}
                                </strong>
                            </td>
                            <td>{{ $patient->name }}</td>
                            <td>{{ $patient->phone }}</td>
                            <td>{{ $patient->age }}</td>
                            <td>
                                <span class="status {{ $patient->gender === 'Male' ? 'processing' : ($patient->gender === 'Female' ? 'completed' : 'pending') }}">
                                    {{ $patient->gender }}
                                </span>
                            </td>
                            <td>
                                @if ($patient->recent_test_name)
                                    <span style="background:var(--gray-800);padding:2px 6px;border-radius:4px;font-size:12px;color:var(--gray-300)">
                                        {{ $patient->recent_test_name }}
                                    </span>
                                @else
                                    <span style="color:var(--gray-500)">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-btns" style="gap:6px">
                                    {{-- Select Patient — pass patient ID to next module --}}
                                    <a href="{{ route(
                                            auth()->user()->isTechnician() && !auth()->user()->isAdmin() && !auth()->user()->isReceptionist()
                                                ? 'patients.readonly.show'
                                                : 'patients.show',
                                            $patient
                                        ) }}"
                                       class="btn btn-primary"
                                       style="padding:4px 12px;font-size:12px;height:auto;border-radius:6px"
                                       data-patient-id="{{ $patient->id }}"
                                       data-patient-mr="{{ $patient->mr_number }}">
                                        Select
                                    </a>

                                    {{-- View History --}}
                                    <a href="{{ route(
                                            auth()->user()->isTechnician() && !auth()->user()->isAdmin() && !auth()->user()->isReceptionist()
                                                ? 'patients.readonly.show'
                                                : 'patients.show',
                                            $patient
                                        ) }}"
                                       class="btn btn-outline"
                                       style="padding:4px 12px;font-size:12px;height:auto;border-radius:6px">
                                        View History
                                    </a>

                                    {{-- Reuse Patient Details --}}
                                    @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                                        <a href="{{ route('patients.create', ['reuse_patient_id' => $patient->id]) }}"
                                           class="btn btn-success"
                                           style="padding:4px 12px;font-size:12px;height:auto;border-radius:6px;background-color:#10b981;color:#fff;border:none">
                                            ♻️ Reuse
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400)">
                                No patients found matching "{{ $term }}"
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
