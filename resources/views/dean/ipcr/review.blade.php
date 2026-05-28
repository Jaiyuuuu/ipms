@extends('layouts.dashboard')

@section('title', 'Dean Review')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Dean Review</h1>
            <p>Approve or reject an IPCR that has been approved by the Program Head.</p>
        </div>

        <div style="background:#fff; border:1px solid #ddd; border-radius:16px; padding:24px; margin-bottom:24px;">
            <h2>{{ $form->faculty_name }} ({{ $form->faculty_email }})</h2>
            <p><strong>Period:</strong> {{ $form->period ?? 'N/A' }}</p>
            <p><strong>Date:</strong> {{ optional($form->ratee_date)->format('Y-m-d') ?? 'N/A' }}</p>
            <p><strong>Program Head Remarks:</strong> {{ $form->program_head_remarks ?? 'None' }}</p>
            <p><strong>Final Rating:</strong> {{ $form->final_rating }}%</p>
            <p><strong>Status:</strong> {{ $form->status }}</p>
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
                <h3>Row Average</h3>
                <p>{{ $form->row_average }}%</p>
            </div>
        </div>

        <form method="POST" action="{{ route('dean.ipcr.action', $form) }}">
            @csrf

            <div style="margin-bottom:24px;">
                <label><strong>Dean Remarks</strong></label>
                <textarea name="dean_remarks" rows="5" style="width:100%; padding:12px;">{{ old('dean_remarks', $form->dean_remarks) }}</textarea>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="submit" name="decision" value="approve" class="card card-link" style="width:auto; padding:12px 20px; background:#2f7a4c; color:#fff;">Approve Final Evaluation</button>
                <button type="submit" name="decision" value="reject" class="card card-link" style="width:auto; padding:12px 20px; background:#a63d3d; color:#fff;">Reject Final Evaluation</button>
            </div>
        </form>
    </section>
@endsection
