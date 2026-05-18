{{-- Reusable header partial: Logo + Patient Information --}}
@if(!isset($withoutHeading) || !$withoutHeading)
<div class="report-header" style="margin-bottom: 0; padding-top: 2px; overflow: hidden;">
    <img src="{{ $logoSrc }}" style="max-height: 130px; width: auto; float: left;" alt="Allied Lab">
    @if($qrSrc)
    <img src="{{ $qrSrc }}" style="height: 75px; width: 75px; float: right; margin-top: 15px;" alt="QR Code">
    @endif
</div>
<div class="report-main-title"></div>
@else
<div style="height: 125px;"></div>
@endif
<div class="patient-info-box">
    <table cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:28%; vertical-align:top; font-size:8.5pt; line-height:1.4; padding:0;">
                <div class="pi-row"><div class="pi-label">Sample No</div><div class="pi-colon">:</div><div class="pi-value">{{ $labReport->specimen_id ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label">MR No</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->mr_number ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label">Visit No</div><div class="pi-colon">:</div><div class="pi-value">{{ $labReport->report_number ?? '—' }}</div></div>
                <div class="pi-row" style="overflow:visible; white-space:nowrap;"><div class="pi-label">NIC</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->cnic ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label">Blood Group</div><div class="pi-colon">:</div><div class="pi-value" style="text-transform:uppercase;">{{ !empty($patient?->blood_group) ? $patient->blood_group : 'Unknown' }}</div></div>
            </td>
            <td style="width:40%; vertical-align:top; font-size:8.5pt; line-height:1.4; padding:0; white-space:nowrap;">
                <div class="pi-row"><div class="pi-label-mid">Patient Name</div><div class="pi-colon">:</div><div class="pi-value-name">{{ $patient?->name ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label-mid">DOB & Age</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->age ?? '—' }}Y</div></div>
                <div class="pi-row"><div class="pi-label-mid">Gender</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->gender ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label-mid">Referred By</div><div class="pi-colon">:</div><div class="pi-value">{{ strtoupper($referredBy) }}</div></div>
                <div class="pi-row" style="overflow:visible;"><div class="pi-label-mid">Requesting Physician</div><div class="pi-colon">:</div><div style="overflow:visible; white-space:nowrap; font-weight:700; color:#000;">{{ strtoupper($reqPhysician) }}</div></div>
            </td>
            <td style="vertical-align:top; font-size:8.5pt; line-height:1.4; padding:0; white-space:nowrap;">
                <div class="pi-row"><div class="pi-label-date">Registered On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $regDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label-date">Collected On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label-date">Received On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label-date">Reported On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $reportDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                <div class="pi-row"><div class="pi-label-date">Sample Source</div><div class="pi-colon">:</div><div class="pi-value-date">{{ !empty($labReport->location) ? strtoupper($labReport->location) : 'TAKEN IN LAB' }}</div></div>
            </td>
        </tr>
    </table>
</div>
