@extends('layouts.dashboard')

@section('title', 'My IPCR Forms')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>My IPCR Forms</h1>
            <p>Manage drafts, submit your evaluation, and see approval progress.</p>
            <a href="{{ route('faculty.ipcr.create') }}" class="card card-link" style="display:inline-block; margin-top:16px; width:auto;">Create New IPCR</a>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Submitted</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->status }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->final_rating }}%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ optional($form->submitted_at)->format('M d, Y') ?? 'Not submitted' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            @if(in_array($form->status, ['Draft', 'Rejected by Program Head', 'Rejected by Dean']))
                                <a href="{{ route('faculty.ipcr.edit', $form) }}">Edit</a>
                            @else
                                <a href="{{ route('faculty.ipcr.show', $form) }}">View</a>
                            @endif

                            @if($form->status === 'Approved')
                                | <a href="{{ route('faculty.ipcr.export', $form) }}" target="_blank">Print</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:12px; text-align:center; color:#555;">No IPCR forms found. Start by creating a new draft.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
