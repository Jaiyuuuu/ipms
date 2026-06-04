@extends('layouts.dashboard')

@section('title', 'HR Personnel Dashboard')

@section('content')
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #1e8449 0%, #2ecc71 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, {{ Auth::user()->name }}</h1>
            <p style="margin: 0; color: #e9f7ef; font-size: 15px;">Human Resources Dashboard &bull; Manage finalized employee records, generate reports, and oversee platform access.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #27ae60;">{{ $approvedFormsCount ?? 0 }}</h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Archived IPCRs</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #2980b9;">0</h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">System Users</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #f39c12;">{{ $myPendingIpcr ?? 0 }}</h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">My IPCRs Pending Review</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Administrative Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="{{ route('hr.ipcr.index') }}" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #27ae60;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">IPCR Archives</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Access the official repository of all finalized, fully approved Individual Performance Commitment and Review forms.</p>
                <span style="color: #27ae60; font-weight: 600; font-size: 13px;">View Archives &rarr;</span>
            </a>

            <a href="{{ route('hr.ipcr.create') }}" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #2980b9;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit My IPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Draft and submit your own personal Performance Commitment Report for evaluation by the VP of Administration.</p>
                <span style="color: #2980b9; font-weight: 600; font-size: 13px;">Start Draft &rarr;</span>
            </a>

            {{-- 
            <a href="#" onclick="alert('User Management module slated for Phase 2')" style="...">
                <h3 style="...">Manage System Users</h3>
                <p style="...">Create new accounts, manage role assignments, and handle password resets for faculty and administrative staff.</p>
                <span style="...">Access Users &rarr;</span>
            </a>
            --}}

        </div>
    </section>
@endsection