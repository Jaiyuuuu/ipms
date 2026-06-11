<?php $__env->startSection('title', 'Faculty Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #5c2d2b 0%, #7a3c39 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #f0c9c8; font-size: 15px;">Faculty Dashboard &bull; Track your performance commitments and evaluation status.</p>
        </div>

        <?php if(isset($rejectedIpcr) && $rejectedIpcr > 0): ?>
            <div style="background: #feeceb; border-left: 4px solid #e74c3c; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center;">
                <strong style="color: #c0392b; margin-right: 10px;">Action Required:</strong>
                <span style="color: #c0392b;">You have <?php echo e($rejectedIpcr); ?> IPCR form(s) returned for revision. Please review your supervisor's remarks.</span>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #2c3e50;"><?php echo e($pendingIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending Approvals</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #27ae60;"><?php echo e($approvedIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Approved IPCRs</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #f39c12;">May 2026</h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Next Deadline</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Quick Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('faculty.ipcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #2980b9;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Create New IPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Draft a new performance commitment report, input actual accomplishments, and attach MOV evidence.</p>
                <span style="color: #2980b9; font-weight: 600; font-size: 13px;">Start Draft &rarr;</span>
            </a>

            <a href="<?php echo e(route('faculty.ipcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #27ae60;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">My IPCR Submissions</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">View the status of your submitted forms, check approval routing, and view your final official ratings.</p>
                <span style="color: #27ae60; font-weight: 600; font-size: 13px;">View Records &rarr;</span>
            </a>

        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-top: 40px; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Recent Activity</h2>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 0; overflow: hidden;">
            <ul style="list-style: none; margin: 0; padding: 0;">
                <li style="padding: 15px 20px; border-bottom: 1px solid #eee; display: flex; align-items: center;">
                    <div style="width: 10px; height: 10px; background: #f39c12; border-radius: 50%; margin-right: 15px;"></div>
                    <div>
                        <p style="margin: 0; color: #333; font-size: 14px;"><strong>System Reminder:</strong> Q2 IPCR Submission deadline is approaching on May 31, 2026.</p>
                        <small style="color: #999;">2 days ago</small>
                    </div>
                </li>
                <li style="padding: 15px 20px; display: flex; align-items: center;">
                    <div style="width: 10px; height: 10px; background: #27ae60; border-radius: 50%; margin-right: 15px;"></div>
                    <div>
                        <p style="margin: 0; color: #333; font-size: 14px;"><strong>Dean Approval:</strong> Your Q1 2026 IPCR has been officially approved and archived.</p>
                        <small style="color: #999;">Last month</small>
                    </div>
                </li>
            </ul>
        </div>

    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/faculty/dashboard.blade.php ENDPATH**/ ?>