<?php $__env->startSection('title', 'Dean Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Dean Dashboard</h1>
            <p>Manage academic departments, approve faculty evaluations, and review college-level performance.</p>
            <?php if(isset($pendingDeanIpcr) && $pendingDeanIpcr > 0): ?>
                <div style="margin-top:16px; font-weight:600; color:#3a6b3a;">You have <?php echo e($pendingDeanIpcr); ?> IPCR form(s) pending final approval.</div>
            <?php endif; ?>
        </div>

        <div class="cards">
            <a href="<?php echo e(route('dean.ipcr.index')); ?>" class="card card-link">
                <h3>Pending Dean Approvals</h3>
                <p>IPCR Review</p>
                <small>Open the Dean approval queue for submissions forwarded by Program Head.</small>
            </a>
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
        <h2>Employee Performance Review</h2>
        <p>Review IPCR submissions, objectives, accomplishments, ratings, and feedback.</p>
        <ul>
            <li>View employee IPCR and assigned KPIs</li>
            <li>Rate objectives and add comments</li>
            <li>Record feedback for each review</li>
        </ul>
    </section>

    <section id="approvals" class="section">
        <h2>Approval Workflow</h2>
        <p>Approve, reject, or return submissions for revision.</p>
        <ul>
            <li>Approve submission</li>
            <li>Reject submission</li>
            <li>Return for revision and add remarks</li>
        </ul>
    </section>

    <section id="monitoring" class="section">
        <h2>Monitoring</h2>
        <p>Track progress and completion status for your team.</p>
        <ul>
            <li>Monitor submission status</li>
            <li>Track completion percentage</li>
            <li>Compare employee progress</li>
        </ul>
    </section>

    <section id="reports" class="section">
        <h2>Reports</h2>
        <p>Generate team and individual performance summaries.</p>
        <ul>
            <li>Team performance report</li>
            <li>Individual employee ratings</li>
            <li>KPI achievement summaries</li>
        </ul>
    </section>

    <section id="notifications" class="section">
        <h2>Notifications</h2>
        <p>Keep track of pending reviews, deadlines, and team messages.</p>
        <ul>
            <li>Evaluation deadlines</li>
            <li>Pending review alerts</li>
            <li>Employee messages</li>
        </ul>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/dean/dashboard.blade.php ENDPATH**/ ?>