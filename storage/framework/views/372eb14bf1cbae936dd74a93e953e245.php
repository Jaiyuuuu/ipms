<?php $__env->startSection('title', 'Vice President Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #d35400 0%, #e67e22 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #fdebd0; font-size: 15px;">Vice President Dashboard &bull; Oversee institutional performance and evaluate College Deans & Directors.</p>
        </div>

        <?php if(isset($pendingVpReviews) && $pendingVpReviews > 0): ?>
            <div style="background: #fef5e7; border-left: 4px solid #e67e22; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center;">
                <strong style="color: #d35400; margin-right: 10px;">Executive Review Required:</strong>
                <span style="color: #d35400;">There are <?php echo e($pendingVpReviews); ?> OPCR submission(s) from Deans/Directors awaiting your official performance rating.</span>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #e67e22;"><?php echo e($pendingVpReviews ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending Subordinate OPCRs</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #f39c12;"><?php echo e($myPendingOpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">My OPCRs Pending President</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Executive Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('vp.opcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #e74c3c;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Rate Subordinate OPCRs</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Access the Dean/Director evaluation queue. Review institutional accomplishments, assign ratings, and forward to the President.</p>
                <span style="color: #e74c3c; font-weight: 600; font-size: 13px;">Open Queue &rarr;</span>
            </a>

            <a href="<?php echo e(route('vp.opcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #8e44ad;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit VP Office OPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Declare strategic targets, allocate budgets, and submit the Office Performance Report for the VP division.</p>
                <span style="color: #8e44ad; font-weight: 600; font-size: 13px;">Draft OPCR &rarr;</span>
            </a>

        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/vp/dashboard.blade.php ENDPATH**/ ?>