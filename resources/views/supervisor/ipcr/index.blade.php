@extends('layouts.dashboard')

@section('title', 'Review Faculty IPCRs')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Review Faculty IPCRs</h1>
            <p>Manage the Supervisor approval queue and evaluate faculty submissions.</p>
        </div>

        @if(session('success'))
            <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:6px; margin-bottom:20px;">{{ session('success') }}</div>
        @endif

        {{-- THE ACTIVE PENDING QUEUE --}}
        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Pending Review Queue</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:10px; margin-bottom:40px; background:white; border-radius:8px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Faculty</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Period</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Submitted</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:15px; border-bottom:1px solid #eee;">{{ $form->user->name }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">{{ optional($form->submitted_at)->format('M d, Y') ?? 'N/A' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">
                            <a href="{{ route('supervisor.ipcr.review', $form) }}" style="color:#e74c3c; font-weight:bold; text-decoration:none;">Review</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:30px; text-align:center; color:#777;">No IPCR submissions currently pending your review.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- THE HISTORICAL AUDIT TRAIL --}}
        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Audit Trail: Processed Forms</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:10px; background:white; border-radius:8px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Faculty</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Period</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Status</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Action Date</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historyForms as $history)
                    <tr style="background: #faf7f7;">
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#666;">{{ $history->user->name }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#666;">{{ $history->period ?? 'N/A' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee; font-weight:600; color: {{ str_contains($history->status, 'Rejected') ? '#a63d3d' : '#1f7a34' }};">{{ $history->status }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#666;">{{ $history->supervisor_reviewed_at ? $history->supervisor_reviewed_at->format('M d, Y h:i A') : 'N/A' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">
                            <a href="{{ route('supervisor.ipcr.show', $history) }}" style="color:#2980b9; font-weight:bold; text-decoration:none;">View File</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#777;">No historical records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection