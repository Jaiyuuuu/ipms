@extends('layouts.dashboard')

@section('title', 'Vice President Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Vice President Dashboard</h1>
            <p>Oversee institutional performance, approve reports, and monitor university-wide KPIs.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total IPCR Submissions</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Approved Forms</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Pending Review</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Overall Rating</h3>
                <p>N/A</p>
            </div>
        </div>
    </section>

    <section id="reports" class="section">
        <h2>Institutional Reports</h2>
        <p>University-level performance summaries and consolidated IPCR reports will appear here.</p>
    </section>

    <section id="analytics" class="section">
        <h2>Analytics & Trends</h2>
        <p>Performance trends across colleges, departments, and units will appear here.</p>
    </section>

    <section id="notifications" class="section">
        <h2>Notifications</h2>
        <p>Alerts for pending approvals and institutional deadlines will appear here.</p>
    </section>
@endsection
