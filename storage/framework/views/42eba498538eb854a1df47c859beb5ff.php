<?php $__env->startSection('title', 'HR Personnel Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>HR Personnel Dashboard</h1>
            <p>Manage employee records, recruitment, onboarding, and HR-specific reports.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Employees</h3>
                <p>142</p>
            </div>
            <div class="card">
                <h3>Open Recruitments</h3>
                <p>6</p>
            </div>
            <div class="card">
                <h3>Pending Onboarding</h3>
                <p>9</p>
            </div>
            <div class="card">
                <h3>Pending Approvals</h3>
                <p>4</p>
            </div>
        </div>
    </section>

    <section id="employees" class="section">
        <h2>Employee Records</h2>
        <p>View and manage employee profiles, contracts, and status.</p>
        <ul>
            <li>Search employees by department or role</li>
            <li>Update employment status</li>
            <li>Review HR documents and credentials</li>
        </ul>
    </section>

    <section id="recruitment" class="section">
        <h2>Recruitment</h2>
        <p>Track open positions, applicants, and hiring progress.</p>
        <ul>
            <li>Manage job openings</li>
            <li>Track candidate status</li>
            <li>Schedule interviews and onboarding</li>
        </ul>
    </section>

    <section id="payroll" class="section">
        <h2>Payroll</h2>
        <p>Review payroll summaries and salary adjustments.</p>
        <ul>
            <li>View payroll cycles</li>
            <li>Approve salary changes</li>
            <li>Monitor benefits and leave balances</li>
        </ul>
    </section>

    <section id="reports" class="section">
        <h2>Reports</h2>
        <p>Generate HR reports for compliance and staffing.</p>
        <ul>
            <li>Employee headcount trends</li>
            <li>Turnover and retention analysis</li>
            <li>Training and development summaries</li>
        </ul>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>