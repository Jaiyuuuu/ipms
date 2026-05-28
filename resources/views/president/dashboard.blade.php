@extends('layouts.dashboard')

@section('title', 'University President Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>University President Dashboard</h1>
            <p>Oversee institutional performance, governance, and executive priorities.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Institutional KPI Score</h3>
                <p>91%</p>
            </div>
            <div class="card">
                <h3>Strategic Goals</h3>
                <p>5 aligned</p>
            </div>
            <div class="card">
                <h3>Policy Approvals</h3>
                <p>2 pending</p>
            </div>
            <div class="card">
                <h3>Announcements</h3>
                <p>1 draft</p>
            </div>
        </div>
    </section>

    <section id="institutional-kpis" class="section">
        <h2>Institutional KPIs</h2>
        <p>Monitor university-level key performance indicators.</p>
        <ul>
            <li>Review academic excellence metrics</li>
            <li>Track accreditation and compliance</li>
            <li>Monitor student success indicators</li>
        </ul>
    </section>

    <section id="governance" class="section">
        <h2>Governance</h2>
        <p>Manage executive governance, board requests, and high-level approvals.</p>
        <ul>
            <li>Review policy decisions</li>
            <li>Approve major institutional plans</li>
            <li>View board and executive action items</li>
        </ul>
    </section>

    <section id="announcements" class="section">
        <h2>Announcements</h2>
        <p>Distribute university-wide communications and updates.</p>
        <ul>
            <li>Create institutional announcements</li>
            <li>Send executive communications</li>
            <li>Monitor announcement status</li>
        </ul>
    </section>
@endsection