@extends('layouts.dashboard')

@section('title', 'Evaluator / Supervisor Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Evaluator / Supervisor Dashboard</h1>
            <p>Review employee performance, approve evaluations, and manage supervisory feedback.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Employees Under Supervision</h3>
                <p>28</p>
            </div>
            <div class="card">
                <h3>Pending Reviews</h3>
                <p>12</p>
            </div>
            <div class="card">
                <h3>Approved Evaluations</h3>
                <p>14</p>
            </div>
            <div class="card">
                <h3>Rejected Evaluations</h3>
                <p>3</p>
            </div>
            <div class="card">
                <h3>Upcoming Deadlines</h3>
                <p>2</p>
            </div>
        </div>
    </section>

    <section id="reviews" class="section">
        <h2>Employee Reviews</h2>
        <p>Review IPCR submissions and provide supervisor feedback.</p>
        <ul>
            <li>Open employee submissions</li>
            <li>Leave ratings and comments</li>
            <li>Approve or request revisions</li>
        </ul>
    </section>

    <section id="approvals" class="section">
        <h2>Approvals</h2>
        <p>Approve performance ratings and finalize evaluation results.</p>
        <ul>
            <li>Approve pending evaluations</li>
            <li>Track submitted forms</li>
            <li>View approval history</li>
        </ul>
    </section>

    <section id="monitoring" class="section">
        <h2>Monitoring</h2>
        <p>Monitor activity and progress for supervised staff.</p>
        <ul>
            <li>Track submission timelines</li>
            <li>Monitor overdue tasks</li>
            <li>View performance trends</li>
        </ul>
    </section>

    <section id="reports" class="section">
        <h2>Reports</h2>
        <p>Generate supervisor-level performance summaries.</p>
        <ul>
            <li>Review staff performance summary</li>
            <li>View evaluation completion rates</li>
            <li>Export supervised employee reports</li>
        </ul>
    </section>
@endsection