@extends('layouts.dashboard')

@section('title', 'Evaluator Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Evaluator Dashboard</h1>
            <p>Review and evaluate faculty performance commitments and ratings across departments.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Evaluations</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Pending Review</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Completed</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Average Rating</h3>
                <p>N/A</p>
            </div>
        </div>
    </section>

    <section id="evaluations" class="section">
        <h2>Evaluation Queue</h2>
        <p>Assigned IPCR forms for evaluation will appear here.</p>
    </section>

    <section id="analytics" class="section">
        <h2>Analytics & Reports</h2>
        <p>Performance trends and evaluation summaries will appear here.</p>
    </section>

    <section id="notifications" class="section">
        <h2>Notifications</h2>
        <p>Receive alerts for pending evaluations and deadlines.</p>
    </section>
@endsection
