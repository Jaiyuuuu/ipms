<?php $__env->startSection('title', 'Endorse IPCR Submissions'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Endorse IPCR Submissions</h1>
            <p>Review and endorse faculty IPCRs that have been rated by the Program Heads.</p>
        </div>

        <?php if(session('success')): ?>
            <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:6px; margin-bottom:20px;"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        
        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Pending Endorsement Queue</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:10px; margin-bottom:40px; background:white; border-radius:8px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Faculty</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Period</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Final Rating</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding:15px; border-bottom:1px solid #eee;"><?php echo e($form->user->name); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee;"><?php echo e($form->period ?? 'N/A'); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; font-weight:bold;"><?php echo e($form->final_rating); ?>%</td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">
                            <a href="<?php echo e(route('director.ipcr.review', $form)); ?>" style="color:#e74c3c; font-weight:bold; text-decoration:none;">Review</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" style="padding:30px; text-align:center; color:#777;">No IPCR submissions currently pending Director approval.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        
        <h2 style="font-size: 18px; color: #2c3e50; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">Audit Trail: Processed Forms</h2>
        <table style="width:100%; border-collapse:collapse; margin-top:10px; background:white; border-radius:8px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Faculty</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Period</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Status</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Action Date</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $historyForms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="background: #faf7f7;">
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#666;"><?php echo e($history->user->name); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#666;"><?php echo e($history->period ?? 'N/A'); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; font-weight:600; color: <?php echo e($history->status == 'Approved' ? '#1f7a34' : '#a63d3d'); ?>;"><?php echo e($history->status); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#666;"><?php echo e($history->director_reviewed_at ? $history->director_reviewed_at->format('M d, Y h:i A') : 'N/A'); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">
                            <a href="<?php echo e(route('director.ipcr.show', $history)); ?>" style="color:#2980b9; font-weight:bold; text-decoration:none;">View File</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#777;">No historical records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/director/ipcr/index.blade.php ENDPATH**/ ?>