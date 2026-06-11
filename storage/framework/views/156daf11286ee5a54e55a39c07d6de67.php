<?php $__env->startSection('title', 'Staff Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #f4ecf7; font-size: 15px;">Staff Portal &bull; Manage your Individual Performance Commitment and Review (IPCR) submissions.</p>
        </div>

        <?php if(isset($rejectedIpcr) && $rejectedIpcr > 0): ?>
            <div style="background: #fdedec; border-left: 4px solid #e74c3c; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center;">
                <strong style="color: #c0392b; margin-right: 10px;">Attention Required:</strong>
                <span style="color: #c0392b;">You have <?php echo e($rejectedIpcr); ?> IPCR submission(s) that were returned for revision. Please review the remarks and resubmit.</span>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #f39c12;"><?php echo e($pendingIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending Review</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #27ae60;"><?php echo e($approvedIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Approved IPCRs</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #e74c3c;"><?php echo e($rejectedIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Returned / Rejected</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Quick Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('staff.ipcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #9b59b6;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit New IPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Draft a new Performance Commitment Report, upload your Means of Verification (MOV), and submit it to your Supervisor.</p>
                <span style="color: #9b59b6; font-weight: 600; font-size: 13px;">Start Draft &rarr;</span>
            </a>

            <a href="<?php echo e(route('staff.ipcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #2980b9;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">View My Submissions</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Check the approval status of your submitted IPCRs, read Supervisor feedback, and view your final computed ratings.</p>
                <span style="color: #2980b9; font-weight: 600; font-size: 13px;">Open History &rarr;</span>
            </a>

        </div>

    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/staff/dashboard.blade.php ENDPATH**/ ?>