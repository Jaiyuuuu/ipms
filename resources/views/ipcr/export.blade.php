@extends('layouts.dashboard')

@section('title', 'IPCR Print View')

@section('content')
    <section class="section content-section active" style="padding:40px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <div>
                <h1>IPCR Report</h1>
                <p>{{ $form->faculty_name }} - {{ $form->faculty_email }}</p>
                <p><strong>Period:</strong> {{ $form->period ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ optional($form->ratee_date)->format('Y-m-d') ?? 'N/A' }}</p>
                <p><strong>Status:</strong> {{ $form->status }}</p>
            </div>
            <button onclick="window.print()" style="padding:12px 20px; background:#5c2d2b; color:#fff; border:none; border-radius:8px; cursor:pointer;">Print / PDF</button>
        </div>

        <div style="background:#fff; border:1px solid #ddd; border-radius:16px; padding:24px;">
            <h2>Ratings Summary</h2>
            <table style="width:100%; border-collapse:collapse; margin-top:16px;">
                <tbody>
                    <tr><td style="padding:12px; border-bottom:1px solid #eee;"><strong>Core Average</strong></td><td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->core_average }}%</td></tr>
                    <tr><td style="padding:12px; border-bottom:1px solid #eee;"><strong>Core Weighted</strong></td><td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->core_weighted }}%</td></tr>
                    <tr><td style="padding:12px; border-bottom:1px solid #eee;"><strong>Support Average</strong></td><td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->support_average }}%</td></tr>
                    <tr><td style="padding:12px; border-bottom:1px solid #eee;"><strong>Support Weighted</strong></td><td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->support_weighted }}%</td></tr>
                    <tr><td style="padding:12px; border-bottom:1px solid #eee;"><strong>Final Rating</strong></td><td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->final_rating }}%</td></tr>
                </tbody>
            </table>

            <div style="margin-top:24px;">
                <h2>Comments and Recommendations</h2>
                <p>{{ $form->faculty_comments ?? 'None' }}</p>
            </div>

            <div style="margin-top:24px; display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                    <h3>Program Head Remarks</h3>
                    <p>{{ $form->program_head_remarks ?? 'None' }}</p>
                </div>
                <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                    <h3>Dean Remarks</h3>
                    <p>{{ $form->dean_remarks ?? 'None' }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
