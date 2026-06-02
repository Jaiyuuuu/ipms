<?php $__env->startSection('title', 'Dean IPCR Queue'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Dean Approval Queue</h1>
            <p>Review IPCR submissions that have been approved by the Program Head.</p>
        </div>

        <?php if(session('success')): ?>
            <div class="alert success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Core Avg</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->user->name); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->period ?? 'N/A'); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->core_average); ?>%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee; font-weight:bold; color:#2f7a4c;"><?php echo e($form->final_rating); ?>%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><a href="<?php echo e(route('dean.ipcr.review', $form)); ?>">Review</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="padding:12px; text-align:center; color:#555;">No IPCR submissions currently pending Dean approval.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        
        <h2 style="margin-top:60px; color:#5c2d2b; border-bottom: 2px solid #eee; padding-bottom:10px;">Audit Trail: Processed Forms</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Action Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $historyForms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="background: #faf7f7;">
                        <td style="padding:12px; border-bottom:1px solid #eee; color:#666;"><?php echo e($history->user->name); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee; color:#666;"><?php echo e($history->period ?? 'N/A'); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee; font-weight:600; color: <?php echo e($history->status == 'Approved' ? '#1f7a34' : '#a63d3d'); ?>;"><?php echo e($history->status); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee; color:#666;"><?php echo e($history->dean_reviewed_at ? $history->dean_reviewed_at->format('M d, Y h:i A') : 'N/A'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" style="padding:12px; text-align:center; color:#555;">No historical records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/head/ipcr/index.blade.php ENDPATH**/ ?>