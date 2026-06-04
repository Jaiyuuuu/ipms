<?php $__env->startSection('title', 'President Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%); border-radius: 12px; padding: 30px; color: white; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h1 style="margin: 0 0 10px 0; font-size: 24px;">Welcome back, <?php echo e(Auth::user()->name); ?></h1>
            <p style="margin: 0; color: #f2d7d5; font-size: 15px;">Office of the President &bull; Final executive approval for University performance targets.</p>
        </div>

        <?php if(isset($pendingPresidentOpcr) && $pendingPresidentOpcr > 0): ?>
            <div style="background: #fdedec; border-left: 4px solid #c0392b; padding: 16px 20px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center;">
                <strong style="color: #c0392b; margin-right: 10px;">Executive Review Required:</strong>
                <span style="color: #c0392b;">There are <?php echo e($pendingPresidentOpcr); ?> VP OPCR submission(s) awaiting your final approval.</span>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #c0392b;"><?php echo e($pendingPresidentOpcr ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">Pending VP OPCRs</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #eee; text-align: center;">
                <h3 style="margin: 0; font-size: 32px; color: #27ae60;"><?php echo e($approvedForms ?? 0); ?></h3>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 13px; text-transform: uppercase; font-weight: 600;">System Approved OPCRs</p>
            </div>
        </div>

        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Executive Actions</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <a href="<?php echo e(route('president.opcr.index')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #c0392b;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Rate VP OPCRs</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Access the executive evaluation queue. Review institutional accomplishments and apply final ratings.</p>
                <span style="color: #c0392b; font-weight: 600; font-size: 13px;">Open Queue &rarr;</span>
            </a>

            <a href="<?php echo e(route('president.opcr.create')); ?>" style="background: white; border: 1px solid #e0e0e0; border-radius: 10px; padding: 25px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; display: block; border-top: 4px solid #8e44ad;">
                <h3 style="color: #2c3e50; margin: 0 0 10px 0; font-size: 18px;">Submit University OPCR</h3>
                <p style="color: #7f8c8d; margin: 0 0 15px 0; font-size: 14px; line-height: 1.5;">Declare strategic targets, allocate budgets, and submit the master Office Performance Report for the University.</p>
                <span style="color: #8e44ad; font-weight: 600; font-size: 13px;">Draft OPCR &rarr;</span>
            </a>

        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/president/dashboard.blade.php ENDPATH**/ ?>