<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 15px;">
            <div>
                <h1 style="margin: 0; font-size: 24px; color: #2c3e50;">Admin dashboard</h1>
            </div>
            <div style="color: #7f8c8d; font-size: 14px;">
                System administrator
            </div>
        </div>

        <!-- 4-Card Top Metric Row -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 30px;">
            <div style="background: #2c3e50; padding: 20px; border-radius: 8px; color: white;">
                <p style="margin: 0 0 10px 0; font-size: 13px; color: #bdc3c7;">Total users</p>
                <h3 style="margin: 0; font-size: 28px; color: white;"><?php echo e($totalUsers ?? 0); ?></h3>
            </div>
            
            <div style="background: #2c3e50; padding: 20px; border-radius: 8px; color: white;">
                <p style="margin: 0 0 10px 0; font-size: 13px; color: #bdc3c7;">Active period</p>
                <h3 style="margin: 0; font-size: 20px; color: white; padding-top:5px;"><?php echo e($activePeriod); ?></h3>
            </div>
            
            <div style="background: #2c3e50; padding: 20px; border-radius: 8px; color: white;">
                <p style="margin: 0 0 10px 0; font-size: 13px; color: #bdc3c7;">Pending system-wide</p>
                <h3 style="margin: 0; font-size: 28px; color: #f39c12;"><?php echo e($pendingSystemWide ?? 0); ?></h3>
            </div>
            
            <div style="background: #2c3e50; padding: 20px; border-radius: 8px; color: white;">
                <p style="margin: 0 0 10px 0; font-size: 13px; color: #bdc3c7;">Not yet submitted</p>
                <h3 style="margin: 0; font-size: 28px; color: #e74c3c;"><?php echo e($notSubmitted ?? 0); ?></h3>
            </div>
        </div>

        <!-- Submission Status Panel -->
        <div style="height: 250px; width: 100%; padding-top: 10px;">
            <canvas id="submissionChart"></canvas>
        </div>

        <!-- LOAD CHART.JS AND RENDER THE GRAPH -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('submissionChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['CCS', 'COE', 'CBA', 'CAS', 'CCJE'],
                        datasets: [
                            {
                                label: 'Approved IPCRs',
                                data: [24, 18, 32, 15, 20],
                                backgroundColor: '#27ae60',
                                borderRadius: 4
                            },
                            {
                                label: 'Pending Endorsement',
                                data: [2, 5, 1, 4, 3],
                                backgroundColor: '#f39c12',
                                borderRadius: 4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 10 } }
                        }
                    }
                });
            });
        </script>

        <!-- Recent Activity Panel -->
        <div style="background: #fdfdfd; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; margin-bottom: 30px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 15px;">
                <h3 style="margin: 0; font-size: 16px; color: #2c3e50;">Recent system activity</h3>
                <a href="#" style="color:#3498db; text-decoration:none; font-size:13px;">View all logs</a>
            </div>
            <ul style="list-style:none; padding:0; margin:0;">
                <li style="padding:12px 0; border-bottom:1px solid #eee; display:flex; justify-content:space-between;">
                    <span style="color:#34495e; font-size:14px;"><strong>Dean Approval:</strong> IPCR for Faculty Member approved by College Dean.</span>
                    <span style="color:#95a5a6; font-size:12px;">5 mins ago</span>
                </li>
                <li style="padding:12px 0; border-bottom:1px solid #eee; display:flex; justify-content:space-between;">
                    <span style="color:#34495e; font-size:14px;"><strong>System Alert:</strong> Nightly database backup completed successfully.</span>
                    <span style="color:#95a5a6; font-size:12px;">2 hours ago</span>
                </li>
                <li style="padding:12px 0; display:flex; justify-content:space-between;">
                    <span style="color:#34495e; font-size:14px;"><strong>User Login:</strong> System Admin logged into the platform.</span>
                    <span style="color:#95a5a6; font-size:12px;">Today, 08:00 AM</span>
                </li>
            </ul>
        </div>

        <!-- Wireframe Note Box -->
        <div style="background: #2c3e50; border-left: 4px solid #e74c3c; padding: 20px; border-radius: 6px; color: white;">
            <p style="margin: 0; font-size: 14px; line-height: 1.6;">
                <strong>Key distinction — admin vs HR:</strong> Admin manages the <em>software system</em> (users, config, settings, logs). HR manages the <em>performance process</em> (records archive, compliance, reports). They are separate roles with different access. Neither one participates in the IPCR rating chain.
            </p>
        </div>

    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>