@extends('layouts.dashboard')

@section('title', 'IT Support Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>IT Support Dashboard</h1>
            <p>Monitor system health, support tickets, backups, and maintenance tasks.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Open Tickets</h3>
                <p>4</p>
            </div>
            <div class="card">
                <h3>System Alerts</h3>
                <p>7</p>
            </div>
            <div class="card">
                <h3>Backup Status</h3>
                <p>OK</p>
            </div>
            <div class="card">
                <h3>Maintenance Tasks</h3>
                <p>3</p>
            </div>
        </div>
    </section>

    <section id="support" class="section">
        <h2>User Technical Support</h2>
        <p>Resolve user issues and provide system support.</p>
        <ul>
            <li>Manage support tickets</li>
            <li>Respond to user inquiries</li>
            <li>Track issue resolution status</li>
        </ul>
    </section>

    <section id="logs" class="section">
        <h2>System Logs</h2>
        <p>Review application logs and error reports.</p>
        <ul>
            <li>Monitor login and activity logs</li>
            <li>Inspect error messages and exceptions</li>
            <li>Audit system events</li>
        </ul>
    </section>

    <section id="backup" class="section">
        <h2>Database Backup</h2>
        <p>Manage database backup and restore operations.</p>
        <ul>
            <li>Schedule backups</li>
            <li>Verify backup health</li>
            <li>Restore from backup</li>
        </ul>
    </section>

    <section id="maintenance" class="section">
        <h2>Maintenance Monitoring</h2>
        <p>Track system maintenance and scheduled updates.</p>
        <ul>
            <li>Maintain system uptime</li>
            <li>Monitor service status</li>
            <li>Plan maintenance windows</li>
        </ul>
    </section>

    <section id="notifications" class="section">
        <h2>Notifications</h2>
        <p>Receive alerts for system events and support tasks.</p>
        <ul>
            <li>System alerts</li>
            <li>Task reminders</li>
            <li>User messages</li>
        </ul>
    </section>
@endsection