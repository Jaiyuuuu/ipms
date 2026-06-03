<?php $__env->startSection('title', 'My IPCR Forms'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>My IPCR Forms</h1>
            <p>View and manage your Individual Performance Commitment and Review (IPCR) submissions.</p>
        </div>

        <?php if(session('success')): ?>
            <div class="alert success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div style="margin-bottom: 20px;">
            <a href="<?php echo e(route('faculty.ipcr.create')); ?>"
               style="display:inline-block; padding:10px 20px; background:#4a7c59; color:#fff; border-radius:8px; text-decoration:none; font-weight:600;">
                + New IPCR Form
            </a>
        </div>

        <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Submitted</th>
                    <th style="text-align:left; padding:12px; border-bottom:2px solid #ddd;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->period ?? 'N/A'); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            <span style="padding:4px 10px; border-radius:20px; font-size:0.85em;
                                background: <?php echo e(str_starts_with($form->status, 'Rejected') ? '#fde8e8' : (str_starts_with($form->status, 'Approved') ? '#e8f5e9' : '#fff8e1')); ?>;
                                color: <?php echo e(str_starts_with($form->status, 'Rejected') ? '#c0392b' : (str_starts_with($form->status, 'Approved') ? '#2e7d32' : '#7b5800')); ?>;">
                                <?php echo e($form->status); ?>

                            </span>
                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            <?php echo e($form->final_rating ? $form->final_rating . '%' : 'N/A'); ?>

                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            <?php echo e(optional($form->submitted_at)->format('M d, Y') ?? 'Not submitted'); ?>

                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            <a href="<?php echo e(route('faculty.ipcr.show', $form)); ?>"
                               style="margin-right:8px; color:#4a7c59; text-decoration:none;">View</a>

                            <?php if(in_array($form->status, ['Draft', 'Rejected by Program Head', 'Rejected by Dean'])): ?>
                                <a href="<?php echo e(route('faculty.ipcr.edit', $form)); ?>"
                                   style="color:#2980b9; text-decoration:none;">Edit</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="padding:24px; text-align:center; color:#777;">
                            You have no IPCR forms yet.
                            <a href="<?php echo e(route('faculty.ipcr.create')); ?>" style="color:#4a7c59;">Create your first one.</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/faculty/ipcr/index.blade.php ENDPATH**/ ?>