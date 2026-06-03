@extends('layouts.dashboard')

@section('title', 'My IPCR Forms')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>My IPCR Forms</h1>
            <p>View and manage your Individual Performance Commitment and Review (IPCR) submissions.</p>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <div style="margin-bottom: 20px;">
            <a href="{{ route('faculty.ipcr.create') }}"
               style="display:inline-block; padding:10px 20px; background:#4a7c59; color:#fff; border-radius:8px; text-decoration:none; font-weight:600;">
                + New IPCR Form
            </a>
        </div>

        <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Submitted</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            <span style="padding:4px 10px; border-radius:20px; font-size:0.85em;
                                background: {{ str_starts_with($form->status, 'Rejected') ? '#fde8e8' : (str_starts_with($form->status, 'Approved') ? '#e8f5e9' : '#fff8e1') }};
                                color: {{ str_starts_with($form->status, 'Rejected') ? '#c0392b' : (str_starts_with($form->status, 'Approved') ? '#2e7d32' : '#7b5800') }};">
                                {{ $form->status }}
                            </span>
                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            {{ $form->final_rating ? $form->final_rating . '%' : 'N/A' }}
                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            {{ optional($form->submitted_at)->format('M d, Y') ?? 'Not submitted' }}
                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            <a href="{{ route('faculty.ipcr.show', $form) }}"
                               style="margin-right:8px; color:#4a7c59; text-decoration:none;">View</a>

                            @if(in_array($form->status, ['Draft', 'Rejected by Program Head', 'Rejected by Dean']))
                                <a href="{{ route('faculty.ipcr.edit', $form) }}"
                                   style="color:#2980b9; text-decoration:none;">Edit</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:24px; text-align:center; color:#777;">
                            You have no IPCR forms yet.
                            <a href="{{ route('faculty.ipcr.create') }}" style="color:#4a7c59;">Create your first one.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
