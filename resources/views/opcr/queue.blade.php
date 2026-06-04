@extends('layouts.dashboard')
@section('title', 'OPCR Review Queue')
@section('content')
    <section class="section content-section active">
        <div class="dashboard-top" style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);">
            <h1>OPCR Review Queue</h1>
            <p>Evaluate and rate Office Performance Commitments submitted by subordinate units.</p>
        </div>
        <table style="width:100%; border-collapse:collapse; background:white; border-radius:8px; overflow:hidden;">
            <thead style="background:#f8f9fa; border-bottom:2px solid #eee;">
                <tr>
                    <th style="padding:15px; text-align:left;">Office / Submitter</th>
                    <th style="padding:15px; text-align:left;">Period</th>
                    <th style="padding:15px; text-align:left;">Status</th>
                    <th style="padding:15px; text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:15px;"><strong>{{ $form->office_name }}</strong><br><small>{{ $form->user->name }}</small></td>
                        <td style="padding:15px;">{{ $form->period }}</td>
                        <td style="padding:15px;"><span style="background:#f39c12; color:white; padding:4px 8px; border-radius:4px; font-size:12px;">{{ $form->status }}</span></td>
                        <td style="padding:15px; text-align:center;"><a href="{{ route($role . '.opcr.review', $form) }}" style="background:#2980b9; color:white; padding:8px 15px; border-radius:4px; text-decoration:none; font-size:13px; font-weight:bold;">Rate Form &rarr;</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="padding:30px; text-align:center; color:#7f8c8d;">No OPCR forms pending your review.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection