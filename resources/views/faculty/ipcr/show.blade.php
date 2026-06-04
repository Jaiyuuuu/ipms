@extends('layouts.dashboard')

@section('title', 'View IPCR')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>IPCR Details</h1>
            <p>Review the current form, computed scores, and approval notes.</p>
        </div>

        <div style="background:#fff; border:1px solid #ddd; border-radius:16px; padding:24px; margin-bottom:24px;">
            <h2>{{ $form->faculty_name }} ({{ $form->faculty_email }})</h2>
            <p><strong>Period:</strong> {{ $form->period ?? 'N/A' }}</p>
            <p><strong>Date:</strong> {{ optional($form->ratee_date)->format('Y-m-d') ?? 'N/A' }}</p>
            <p><strong>Status:</strong> {{ $form->status }}</p>
            <p><strong>Department:</strong> {{ $form->faculty_department ?? 'N/A' }}</p>
            <p><strong>Position:</strong> {{ $form->faculty_position ?? 'N/A' }}</p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:24px;">
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Core Average</h3>
                <p>{{ $form->core_average }}%</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Core Weighted</h3>
                <p>{{ $form->core_weighted }}%</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Support Average</h3>
                <p>{{ $form->support_average }}%</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Support Weighted</h3>
                <p>{{ $form->support_weighted }}%</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Final Rating</h3>
                <p>{{ $form->final_rating }}%</p>
            </div>
        </div>

        <div style="margin-bottom:24px;">
            <h2>Objective Summary</h2>
            <p>{{ $form->objective_summary ?? 'Not provided' }}</p>
        </div>

        <div style="margin-bottom:24px;">
            <h2>Comments and Recommendations</h2>
            <p>{{ $form->faculty_comments ?? 'Not provided' }}</p>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <div style="background:#f6f6f6; padding:20px; border-radius:14px;">
                <h3>Program Head Remarks</h3>
                <p>{{ $form->program_head_remarks ?? 'None' }}</p>
            </div>
            <div style="background:#f6f6f6; padding:20px; border-radius:14px;">
                <h3>Dean Remarks</h3>
                <p>{{ $form->dean_remarks ?? 'None' }}</p>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <div style="background:#fff; padding:20px; border-radius:14px; border:1px solid #ddd;">
                <h3>Assessment Details</h3>
                <p><strong>Discussed with:</strong> {{ $form->discussed_with ?? 'N/A' }}</p>
                <p><strong>Discussed date:</strong> {{ optional($form->discussed_date)->format('Y-m-d') ?? 'N/A' }}</p>
                <p><strong>Assessed by:</strong> {{ $form->assessed_by ?? 'N/A' }}</p>
                <p><strong>Assessed date:</strong> {{ optional($form->assessed_date)->format('Y-m-d') ?? 'N/A' }}</p>
                <p><strong>Final rating date:</strong> {{ optional($form->final_rating_date)->format('Y-m-d') ?? 'N/A' }}</p>
            </div>
            <div style="background:#fff; padding:20px; border-radius:14px; border:1px solid #ddd;">
                <h3>Approval Trail</h3>
                <p><strong>Program Head:</strong> {{ optional($form->programHeadReviewer)->name ?? 'N/A' }}</p>
                <p><strong>Dean:</strong> {{ optional($form->deanReviewer)->name ?? 'N/A' }}</p>
            </div>
        </div>

        @if($form->status === 'Approved')
            <div style="margin-top:24px; text-align: right;" class="no-print">
                <button onclick="window.print()" style="background: #2c3e50; color: white; padding: 12px 24px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    Print Official Document
                </button>
            </div>
        @endif
    </section>

    <style>
        @media print {
            /* 1. Hide the sidebar and the print button itself */
            .sidebar, .no-print { 
                display: none !important; 
            }
            
            /* 2. Expand the main content to fill the paper */
            .content-section { 
                width: 100% !important; 
                margin: 0 !important; 
                padding: 0 !important; 
                box-shadow: none !important; 
                background: white !important;
            }

            /* 3. Ensure tables look good on paper */
            table { page-break-inside: auto; }
            tr    { page-break-inside: avoid; page-break-after: auto; }
            
            /* 4. Remove default browser margins to fit more content */
            @page { margin: 1cm; }
        }
    </style>
@endsection
