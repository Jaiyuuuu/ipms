<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Admin Dashboard</h1>
            <p>Manage the entire IPMS system including users, departments, KPIs, evaluations, reports, notifications, and system settings.</p>
        </div>

        <div class="cards">
            <a href="<?php echo e(route('admin.ipcr.index')); ?>" class="card card-link">
                <h3>IPCR Management</h3>
                <p>View All Forms</p>
                <small>Browse, filter, and export IPCR records across all faculty.</small>
            </a>
            <div class="card">
                <h3>Total Employees</h3>
                <p>142</p>
            </div>
            <div class="card">
                <h3>Total Submitted IPCR</h3>
                <p>128</p>
            </div>
            <div class="card">
                <h3>Total Submitted OPCR</h3>
                <p>24</p>
            </div>
            <div class="card">
                <h3>Pending Approvals</h3>
                <p>18</p>
            </div>
            <div class="card">
                <h3>Approved Evaluations</h3>
                <p>95</p>
            </div>
            <div class="card">
                <h3>Rejected Evaluations</h3>
                <p>7</p>
            </div>
            <div class="card">
                <h3>Active Evaluation Period</h3>
                <p>Q2 2026</p>
            </div>
        </div>

        <section class="section">
            <h2>Quick Insights</h2>
            <ul>
                <li>Top performing department: Office of Academic Affairs</li>
                <li>Submission completion rate: 88%</li>
                <li>Pending approval pie chart and activity logs are available in Reports</li>
            </ul>
        </section>
    </section>

    <section id="users" class="section">
        <h2>User Management</h2>
        <p>Manage users, roles, access, and account status.</p>
        <ul>
            <li>Add, edit, and delete users</li>
            <li>Assign roles and reset passwords</li>
            <li>Activate / deactivate accounts</li>
            <li>View employee ID, name, email, department, position, role, and status</li>
        </ul>
    </section>

    <section id="departments" class="section">
        <h2>Department & Office Management</h2>
        <p>Maintain academic and administrative units.</p>
        <ul>
            <li>Add and edit departments</li>
            <li>Assign department heads</li>
            <li>View office lists and faculty per department</li>
        </ul>
    </section>

    <section id="kpis" class="section">
        <h2>KPI & Objective Management</h2>
        <p>Configure performance indicators, ratings, and forms.</p>
        <ul>
            <li>Create KPI categories and indicators</li>
            <li>Set rating scales and evaluation criteria</li>
            <li>Configure IPCR and OPCR forms</li>
        </ul>
    </section>

    <section id="evaluations" class="section">
        <h2>Evaluation Management</h2>
        <p>Monitor and control the evaluation lifecycle.</p>
        <ul>
            <li>Monitor evaluations across roles</li>
            <li>Open and close evaluation periods</li>
            <li>Review, approve, reject, and view history</li>
        </ul>
    </section>

    <section id="reports" class="section">
        <h2>Reports & Analytics</h2>
        <p>Generate performance reports and visualize trends.</p>
        <ul>
            <li>Employee performance reports</li>
            <li>Department performance reports</li>
            <li>Top performers, delayed submissions, and summary analytics</li>
        </ul>
    </section>

    <section id="analytics" class="section">
        <h2>Analytics</h2>
        <p>Review performance trends, KPI achievement, and comparisons.</p>
        <ul>
            <li>Performance graphs and KPI trends</li>
            <li>Comparative analysis across departments</li>
            <li>Historical performance trends</li>
        </ul>
    </section>

    <section id="tracking" class="section">
        <h2>Document Tracking</h2>
        <p>Track form submissions and approval workflows.</p>
        <ul>
            <li>Track submission and approval status</li>
            <li>View workflow history and document timelines</li>
        </ul>
    </section>

    <section id="notifications" class="section">
        <h2>Notification Management</h2>
        <p>Send announcements, reminders, and system alerts.</p>
        <ul>
            <li>Broadcast announcements</li>
            <li>Send deadline and email reminders</li>
            <li>Manage system notifications</li>
        </ul>
    </section>

    <section id="audit" class="section">
        <h2>Audit Trail</h2>
        <p>View logs for security and compliance.</p>
        <ul>
            <li>Login logs and user activities</li>
            <li>Edit history and approval trails</li>
            <li>Track changes and audit actions</li>
        </ul>
    </section>

    <section id="settings" class="section">
        <h2>System Settings</h2>
        <p>Configure school settings, evaluation periods, and maintenance tools.</p>
        <ul>
            <li>School information</li>
            <li>Evaluation period configuration</li>
            <li>Security, backup, and database maintenance</li>
        </ul>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>