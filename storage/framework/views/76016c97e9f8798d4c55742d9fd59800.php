<?php $__env->startSection('title', 'Director Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #d5d8dc; font-size: 15px;">Directorate Dashboard &bull; Endorse personnel commitments and manage directorate-wide performance.</p>
        </div>

        <?php if(isset($pendingDirectorIpcr) && $pendingDirectorIpcr > 0): ?>
            <div style="background: #e8ecf1; border-left: 4px solid #34495e; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center;">
                <strong style="color: #2c3e50; margin-right: 10px;">Endorsement Required:</strong>
                <span style="color: #2c3e50;">There are <?php echo e($pendingDirectorIpcr); ?> personnel IPCR submission(s) awaiting your final review and endorsement.</span>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #34495e;"><?php echo e($pendingDirectorIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending Endorsements</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #27ae60;">0</h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Directorate OPCR Rating</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #e67e22;"><?php echo e($myPendingIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">My IPCRs Pending VP</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Workflow Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('director.ipcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #e74c3c;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Endorse Personnel IPCRs</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Access the approval queue. Review ratings provided by Supervisors and apply final endorsement.</p>
                <span style="color: #e74c3c; font-weight: 600; font-size: 13px;">Open Queue &rarr;</span>
            </a>

            <!-- <a href="<?php echo e(route('director.opcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #34495e;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit My IPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Draft and submit your own personal Performance Commitment Report for evaluation by the VP Admin.</p>
                <span style="color: #34495e; font-weight: 600; font-size: 13px;">Start Draft &rarr;</span>
            </a> -->

            <a href="<?php echo e(route('director.opcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #f39c12;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit Directorate OPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Consolidate administrative performances and submit the Office Performance Commitment Report for your directorate.</p>
                <span style="color: #f39c12; font-weight: 600; font-size: 13px;">Draft OPCR &rarr;</span>
            </a>

        </div>

    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/director/dashboard.blade.php ENDPATH**/ ?>