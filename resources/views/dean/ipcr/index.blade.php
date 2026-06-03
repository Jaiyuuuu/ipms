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
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->core_average }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->final_rating }}%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><a href="{{ route('dean.ipcr.review', $form) }}">Review</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:12px; text-align:center; color:#555;">No IPCR submissions currently pending Dean approval.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
