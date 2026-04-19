@extends('layouts.app')

@section('title', 'Preview PDF Report ' . $labReport->report_number)

@section('content')
    <div class="card" style="margin-bottom:1.5rem">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
            <h3>Preview Report: {{ $labReport->report_number }}</h3>
            
            <div style="display:flex; gap:10px;">
                <a href="{{ route('lab-reports.show', $labReport) }}" class="btn btn-outline">
                    ← Back to Report
                </a>
                
                <form method="POST" action="{{ route('lab-reports.generate-pdf', $labReport) }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="background-color: #2563eb;">
                        📄 Generate Final PDF
                    </button>
                </form>

                <a href="{{ route('lab-reports.print', $labReport) }}" target="_blank" class="btn btn-primary" style="background-color: #4f46e5; border-color: #4338ca;">
                    🖨️ Print Directly
                </a>
            </div>
        </div>
        <div class="card-body" style="background-color: #e2e8f0; padding: 20px; display: flex; justify-content: center;">
            
            <!-- This container simulates an A4 paper -->
            <div style="width: 210mm; min-height: 297mm; background-color: white; padding: 10mm; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1); box-sizing: border-box; display: flex; flex-direction: column;">
                
                <!-- We simply include the exact same blade used for PDF generation -->
                @include('pdf.lab-report', ['labReport' => $labReport, 'is_include' => true])
                
            </div>
            
        </div>
    </div>
@endsection
