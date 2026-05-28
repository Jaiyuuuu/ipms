@extends('layouts.dashboard')

@section('title', 'Program Head IPCR Review')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Program Head Review Queue</h1>
            <p>Review faculty IPCR submissions and forward approved forms to the Dean.</p>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Submitted</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->user->name }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->status }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ optional($form->submitted_at)->format('M d, Y') ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><a href="{{ route('head.ipcr.review', $form) }}">Review</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:12px; text-align:center; color:#555;">No IPCR submissions awaiting Program Head review.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
