<?php $__env->startSection('title', 'Program Head Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #2980b9 0%, #3498db 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #ebf5fb; font-size: 15px;">Program Head Dashboard &bull; Evaluate faculty commitments and manage program-wide performance (OPCR).</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #e74c3c;"><?php echo e($pendingHeadIpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending Faculty Reviews</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #3498db;"><?php echo e($myPendingOpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">My OPCRs Pending Dean</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Workflow Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('head.ipcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #e74c3c;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Evaluate Faculty IPCRs</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Access the faculty submission queue. Evaluate evidence, assign ratings, and forward to the College Dean.</p>
                <span style="color: #e74c3c; font-weight: 600; font-size: 13px;">Open Queue &rarr;</span>
            </a>

            <a href="<?php echo e(route('head.opcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #3498db;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit Program OPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Draft and submit the Office Performance Commitment Report for your program. This routes directly to the Dean.</p>
                <span style="color: #3498db; font-weight: 600; font-size: 13px;">Start Draft &rarr;</span>
            </a>

            <a href="<?php echo e(route('head.opcr.my_forms')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #2ecc71;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">View My OPCR Forms</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Track the status of your submitted OPCRs, read Dean feedback, and view your final computed ratings.</p>
                <span style="color: #2ecc71; font-weight: 600; font-size: 13px;">Open History &rarr;</span>
            </a>

        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/head/dashboard.blade.php ENDPATH**/ ?>