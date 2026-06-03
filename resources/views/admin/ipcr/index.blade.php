@extends('layouts.dashboard')

@section('title', 'Admin IPCR Records')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Admin IPCR Records</h1>
            <p>Manage all IPCR records across faculty, Program Head, and Dean approvals.</p>
        </div>

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Program Head</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Dean</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->faculty_name }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->status }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->final_rating }}%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ optional($form->programHeadReviewer)->name ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ optional($form->deanReviewer)->name ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:12px; text-align:center; color:#555;">No IPCR records available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
