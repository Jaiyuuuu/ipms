
<?php $__env->startSection('title', 'OPCR Review Queue'); ?>
<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <div class="dashboard-top" style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);">
            <h1>OPCR Review Queue</h1>
            <p>Evaluate and rate Office Performance Commitments submitted by subordinate units.</p>
        </div>
        <table style="width:100%; border-collapse:collapse; background:white; border-radius:8px; overflow:hidden;">
            <thead style="background:#f8f9fa; border-bottom:2px solid #eee;">
                <tr>
                    <th style="padding:15px; text-align:left;">Office / Submitter</th>
                    <th style="padding:15px; text-align:left;">Period</th>
                    <th style="padding:15px; text-align:left;">Status</th>
                    <th style="padding:15px; text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:15px;"><strong><?php echo e($form->office_name); ?></strong><br><small><?php echo e($form->user->name); ?></small></td>
                        <td style="padding:15px;"><?php echo e($form->period); ?></td>
                        <td style="padding:15px;"><span style="background:#f39c12; color:white; padding:4px 8px; border-radius:4px; font-size:12px;"><?php echo e($form->status); ?></span></td>
                        <td style="padding:15px; text-align:center;"><a href="<?php echo e(route($role . '.opcr.review', $form)); ?>" style="background:#2980b9; color:white; padding:8px 15px; border-radius:4px; text-decoration:none; font-size:13px; font-weight:bold;">Rate Form &rarr;</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" style="padding:30px; text-align:center; color:#7f8c8d;">No OPCR forms pending your review.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/opcr/queue.blade.php ENDPATH**/ ?>