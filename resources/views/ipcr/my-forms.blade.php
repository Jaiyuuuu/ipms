@extends('layouts.dashboard')

@section('title', 'My IPCR Forms')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>My IPCR Forms</h1>
            <p>Manage your personal performance commitments, drafts, and submissions.</p>
            
            <a href="{{ route(Auth::user()->role . '.ipcr.create') }}" class="card card-link" style="display:inline-block; margin-top:16px; width:auto; background:#2980b9; color:white; padding:10px 20px; border-radius:6px;">+ New IPCR Form</a>
        </div>

        @if(session('success'))
            <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:6px; margin-bottom:20px;">{{ session('success') }}</div>
        @endif

        <table style="width:100%; border-collapse:collapse; margin-top:20px; background:white; border-radius:8px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Period</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Status</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Final Rating</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Submitted</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#555;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee; font-weight:600; color:{{ $form->status === 'Approved' ? '#27ae60' : '#2980b9' }}">{{ $form->status }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#555;">{{ $form->final_rating ? $form->final_rating . '%' : 'N/A' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#555;">{{ optional($form->submitted_at)->format('M d, Y') ?? 'Draft' }}</td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">
                            <a href="{{ route(Auth::user()->role . '.ipcr.show', $form) }}" style="color:#27ae60; text-decoration:none; font-weight:bold;">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#777;">You have no personal IPCR forms yet. Click '+ New IPCR Form' to start.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection