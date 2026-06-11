<?php $__env->startSection('title', 'Supervisor Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #16a085 0%, #1abc9c 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #e8f8f5; font-size: 15px;">Supervisor Dashboard &bull; Manage staff performance, review accomplishments, and assign ratings.</p>
        </div>

        <?php if(isset($pendingSupervisorIpcr) && $pendingSupervisorIpcr > 0): ?>
            <div style="background: #e8f8f5; border-left: 4px solid #1abc9c; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center;">
                <strong style="color: #117864; margin-right: 10px;">Review Required:</strong>
                <span style="color: #117864;">There are <?php echo e($pendingSupervisorIpcr); ?> staff IPCR submission(s) awaiting your official rating.</span>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #1abc9c;"><?php echo e($pendingSupervisorIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending Staff Reviews</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #f39c12;"><?php echo e($myPendingIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">My IPCRs Pending Director</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Workflow Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('supervisor.ipcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #1abc9c;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Review Staff IPCRs</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Access the staff evaluation queue. Review accomplishments, assign Q/E/T ratings, and forward to the Director.</p>
                <span style="color: #1abc9c; font-weight: 600; font-size: 13px;">Open Queue &rarr;</span>
            </a>

            <a href="<?php echo e(route('supervisor.ipcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #34495e;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit My IPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Draft and submit your own personal Performance Commitment Report for evaluation by the Director.</p>
                <span style="color: #34495e; font-weight: 600; font-size: 13px;">Start Draft &rarr;</span>
            </a>

        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/supervisor/dashboard.blade.php ENDPATH**/ ?>