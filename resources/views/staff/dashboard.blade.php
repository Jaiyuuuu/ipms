@extends('layouts.dashboard')

@section('title', 'Staff Dashboard')

@section('content')
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Staff Dashboard</h1>
            <p>Access your profile, tasks, accomplishments, and evaluation results.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Pending Tasks</h3>
                <p>5</p>
            </div>
            <div class="card">
                <h3>Accomplishments Submitted</h3>
                <p>12</p>
            </div>
            <div class="card">
                <h3>Evaluation Status</h3>
                <p>On schedule</p>
            </div>
            <div class="card">
                <h3>Notifications</h3>
                <p>3 new</p>
            </div>
        </div>
    </section>

    <section id="profile" class="section">
        <h2>My Profile</h2>
        <p>Update your contact, position, and personal information.</p>
        <ul>
            <li>View employment details</li>
            <li>Update profile and contact info</li>
            <li>View assigned department</li>
        </ul>
    </section>

    <section id="tasks" class="section">
        <h2>Tasks</h2>
        <p>Review current assignments and deadlines.</p>
        <ul>
            <li>Complete rating forms</li>
            <li>Submit accomplishments</li>
            <li>Track task progress</li>
        </ul>
    </section>

    <section id="accomplishments" class="section">
        <h2>Accomplishments</h2>
        <p>Submit and review your recent achievements.</p>
        <ul>
            <li>Upload accomplishments</li>
            <li>View supervisor feedback</li>
            <li>Track submission history</li>
        </ul>
    </section>

    <section id="results" class="section">
        <h2>Evaluation Results</h2>
        <p>See your performance scores and commentary.</p>
        <ul>
            <li>Review final ratings</li>
            <li>Read supervisor comments</li>
            <li>Track improvement goals</li>
        </ul>
    </section>
@endsection