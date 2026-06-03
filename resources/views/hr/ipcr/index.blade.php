@extends('layouts.dashboard')

@section('title', 'HR - IPCR Archives')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>HR Office: IPCR Archives</h1>
            <p>Official records of all final approved Individual Performance Commitment and Review forms.</p>
        </div>

        <table style="width:100%; border-collapse:collapse; margin-top:20px; background:white; box-shadow:0 4px 15px rgba(0,0,0,0.05); border-radius:8px; overflow:hidden;">
            <thead style="background:#5c2d2b; color:white;">
                <tr>
                    <th style="text-align:left; padding:15px;">Faculty</th>
                    <th style="text-align:left; padding:15px;">Period</th>
                    <th style="text-align:left; padding:15px;">Final Rating</th>
                    <th style="text-align:left; padding:15px;">Date Approved</th>
                    <th style="text-align:center; padding:15px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($archivedForms as $form)
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:15px;">
                            <strong>{{ $form->user->name }}</strong><br>
                            <span style="font-size:12px; color:#666;">{{ $form->faculty_department }}</span>
                        </td>
                        <td style="padding:15px;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:15px; font-weight:bold; color:#2f7a4c;">{{ $form->final_rating }}%</td>
                        <td style="padding:15px; color:#555;">{{ optional($form->dean_reviewed_at)->format('M d, Y') }}</td>
                        <td style="padding:15px; text-align:center;">
                            {{-- This link will trigger the PDF Export feature in Phase 2 --}}
                            <a href="#" style="background:#2980b9; color:white; padding:8px 12px; border-radius:4px; text-decoration:none; font-size:13px;" onclick="alert('PDF Generation slated for Phase 2 development.')">Export PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:#777;">No approved IPCR forms are currently archived.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection