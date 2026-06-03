@extends('layouts.dashboard')

@section('title', 'Department Head Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Department Head Dashboard</h1>
            <p>Manage department performance, targets, faculty progress, and department-level reporting.</p>
            @if(isset($pendingHeadIpcr) && $pendingHeadIpcr > 0)
                <div style="margin-top:16px; font-weight:600; color:#3a6b3a;">There are {{ $pendingHeadIpcr }} IPCR submission(s) awaiting your review.</div>
            @endif
        </div>

        <div class="cards">
            <a href="{{ route('head.ipcr.index') }}" class="card card-link">
                <h3>Review IPCR Submissions</h3>
                <p>Program Head Queue</p>
                <small>Open the IPCR review queue and approve or reject faculty submissions.</small>
            </a>
            <div class="card">
                <h3>Office Performance Rating</h3>
                <p>84%</p>
            </div>
            <div class="card">
                <h3>Completed Targets</h3>
                <p>18</p>
            </div>
            <div class="card">
                <h3>Pending Office Reports</h3>
                <p>5</p>
            </div>
            <div class="card">
                <h3>Department KPI Progress</h3>
                <p>76%</p>
            </div>
        </div>
    </section>

    <section id="office-objectives" class="section">
        <h2>Office Objectives</h2>
        <p>Create and manage OPCR targets and office KPIs.</p>
        <ul>
            <li>Create OPCR targets</li>
            <li>Assign office KPIs</li>
            <li>Monitor department progress</li>
        </ul>
    </section>

    <section id="office-evaluations" class="section">
        <h2>Office Performance Evaluation</h2>
        <p>Evaluate office accomplishments, submit reports, and compare results.</p>
        <ul>
            <li>Evaluate office accomplishments</li>
            <li>Submit office reports</li>
            <li>Compare department results</li>
        </ul>
    </section>

    <section id="analytics" class="section">
        <h2>Analytics & Reports</h2>
        <p>View office rankings, performance trends, and achievement summaries.</p>
        <ul>
            <li>Office ranking</li>
            <li>Department performance trends</li>
            <li>Overall office achievement</li>
        </ul>
    </section>

    <section id="notifications" class="section">
        <h2>Notifications</h2>
        <p>Receive alerts for office deadlines and report submissions.</p>
        <ul>
            <li>Submission reminders</li>
            <li>Evaluation alerts</li>
            <li>Sign-off notifications</li>
        </ul>
    </section>
@endsection
