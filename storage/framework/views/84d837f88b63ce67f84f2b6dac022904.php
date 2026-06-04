

<?php $__env->startSection('title', 'My IPCR Forms'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>My IPCR Forms</h1>
            <p>Manage your personal performance commitments, drafts, and submissions.</p>
            
            <a href="<?php echo e(route(Auth::user()->role . '.ipcr.create')); ?>" class="card card-link" style="display:inline-block; margin-top:16px; width:auto; background:#2980b9; color:white; padding:10px 20px; border-radius:6px;">+ New IPCR Form</a>
        </div>

        <?php if(session('success')): ?>
            <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:6px; margin-bottom:20px;"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table style="width:100%; border-collapse:collapse; margin-top:20px; background:white; border-radius:8px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Period</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Status</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Final Rating</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Submitted</th>
                    <th style="text-align:left; padding:15px; border-bottom:2px solid #eee; background:#f8f9fa; color:#2c3e50;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#555;"><?php echo e($form->period ?? 'N/A'); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; font-weight:600; color:<?php echo e($form->status === 'Approved' ? '#27ae60' : '#2980b9'); ?>"><?php echo e($form->status); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#555;"><?php echo e($form->final_rating ? $form->final_rating . '%' : 'N/A'); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee; color:#555;"><?php echo e(optional($form->submitted_at)->format('M d, Y') ?? 'Draft'); ?></td>
                        <td style="padding:15px; border-bottom:1px solid #eee;">
                            <a href="<?php echo e(route(Auth::user()->role . '.ipcr.show', $form)); ?>" style="color:#27ae60; text-decoration:none; font-weight:bold;">View</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#777;">You have no personal IPCR forms yet. Click '+ New IPCR Form' to start.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/ipcr/my-forms.blade.php ENDPATH**/ ?>