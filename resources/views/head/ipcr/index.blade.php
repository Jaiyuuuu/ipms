@extends('layouts.dashboard')

@section('title', 'Dean IPCR Queue')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Dean Approval Queue</h1>
            <p>Review IPCR submissions that have been approved by the Program Head.</p>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Core Avg</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->user->name }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->core_average }}%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee; font-weight:bold; color:#2f7a4c;">{{ $form->final_rating }}%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><a href="{{ route('dean.ipcr.review', $form) }}">Review</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:12px; text-align:center; color:#555;">No IPCR submissions currently pending Dean approval.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- AUDIT TRAIL --}}
        <h2 style="margin-top:60px; color:#5c2d2b; border-bottom: 2px solid #eee; padding-bottom:10px;">Audit Trail: Processed Forms</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Action Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historyForms as $history)
                    <tr style="background: #faf7f7;">
                        <td style="padding:12px; border-bottom:1px solid #eee; color:#666;">{{ $history->user->name }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee; color:#666;">{{ $history->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee; font-weight:600; color: {{ $history->status == 'Approved' ? '#1f7a34' : '#a63d3d' }};">{{ $history->status }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee; color:#666;">{{ $history->dean_reviewed_at ? $history->dean_reviewed_at->format('M d, Y h:i A') : 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:12px; text-align:center; color:#555;">No historical records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection