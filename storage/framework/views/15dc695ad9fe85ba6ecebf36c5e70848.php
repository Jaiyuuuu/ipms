<?php $__env->startSection('title', $action === 'create' ? 'Create IPCR' : 'Edit IPCR'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $coreRows = [
            ['key' => 'core_1', 'title' => 'Physical and documentary preparations pertaining to conduct of trainings and seminars', 'indicator' => 'Ensure 100% training documents/materials are prepared before the conduct of training and documents are properly labelled and filed upon completion.'],
            ['key' => 'core_2', 'title' => 'Collection and safekeeping of submission of employee semestral performance evaluation results', 'indicator' => '100% of faculty performance evaluation are properly filed.'],
            ['key' => 'core_3', 'title' => 'Safekeeping of awarding and recognition documents', 'indicator' => '100% Awarding and Recognition materials and documents are properly filed and kept.'],
            ['key' => 'core_4', 'title' => 'Consolidation of SALN', 'indicator' => '100% of permanent employees have submitted their SALN before May 2025.'],
            ['key' => 'core_5', 'title' => 'Office communications', 'indicator' => '100% of office communications that are being attached with the requested documents were routed within 24 hours.']
        ];
        $supportRows = [
            ['key' => 'support_1', 'title' => 'Meeting Attendance', 'indicator' => '100% attendance to meetings called by the immediate supervisor.'],
            ['key' => 'support_2', 'title' => 'Punctuality', 'indicator' => '0 to 2 times tardy/undertime a month.'],
            ['key' => 'support_3', 'title' => 'Daily Time Record', 'indicator' => 'Timely submission of DTR every month.'],
            ['key' => 'support_4', 'title' => 'Uniform', 'indicator' => 'Regularly wearing of prescribed uniform & ID.'],
            ['key' => 'support_5', 'title' => 'Values', 'indicator' => 'Demonstrate positive values towards work, peers, clients, & supervisor.'],
            ['key' => 'support_6', 'title' => 'Housekeeping', 'indicator' => 'Maintain cleanliness & orderliness of work area.']
        ];
    ?>

    <section class="section content-section active">
        <style>
            .ipcr-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 14px; background: white; }
            .ipcr-table th { background: #5c2d2b; color: white; padding: 12px; border: 1px solid #ddd; text-align: left; }
            .ipcr-table td { padding: 10px; border: 1px solid #ddd; vertical-align: top; }
            .col-title { width: 30%; font-weight: 600; background: #fdfdfd; }
            .col-indicator { width: 35%; background: #fdfdfd; }
            .col-actual { width: 20%; }
            .col-evidence { width: 15%; text-align: center; }
            .textarea-actual { width: 100%; height: 80px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; resize: vertical; font-family: inherit; }
            .file-input { width: 100%; font-size: 12px; }
        </style>

        <div class="dashboard-top">
            <h1><?php echo e($action === 'create' ? 'New IPCR Submission' : 'Edit IPCR Submission'); ?></h1>
            <p>Record your actual accomplishments row-by-row and upload your verification documents. Official numerical ratings will be completed exclusively by your supervisor.</p>
        </div>

        <?php if($errors->any()): ?>
            <div style="background:#ffebee; color:#c62828; padding:15px; margin-bottom:20px; border-radius:8px; border-left: 4px solid #c62828;">
                <ul style="margin-left: 20px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($error); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <?php
            $submitRoute = ($action === 'create') ? route(Auth::user()->role . '.ipcr.store') : route(Auth::user()->role . '.ipcr.update', $form);
        ?>
        <form method="POST" action="<?php echo e($submitRoute); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; background: #fdfdfd; padding: 20px; border: 1px solid #eee; border-radius: 8px;">
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 13px; color:#555;">Evaluation Period</label>
                    <input type="text" name="period" value="<?php echo e(old('period', $form->period ?? 'January - June 2026')); ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 13px; color:#555;">Submission Date</label>
                    <input type="date" name="ratee_date" value="<?php echo e(old('ratee_date', optional($form->ratee_date)->format('Y-m-d') ?? now()->format('Y-m-d'))); ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
            </div>

            <h2 style="font-size: 18px; margin-bottom: 15px; color: #5c2d2b;">I. CORE FUNCTIONS (90%)</h2>
            <table class="ipcr-table">
                <thead>
                    <tr>
                        <th class="col-title">MFOs / PAPs</th>
                        <th class="col-indicator">Success Indicator</th>
                        <th class="col-actual">Actual Accomplishments</th>
                        <th class="col-evidence">Means of Verification (MOV)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $coreRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($key = $row['key']); ?>
                        <tr>
                            <td class="col-title"><?php echo e($row['title']); ?></td>
                            <td class="col-indicator"><?php echo e($row['indicator']); ?></td>
                            <td class="col-actual">
                                <textarea name="<?php echo e($key); ?>_actual" class="textarea-actual" placeholder="Enter specific outputs achieved..." required><?php echo e(old("{$key}_actual", $form->{$key . '_actual'} ?? '')); ?></textarea>
                            </td>
                            <td class="col-evidence">
                                <?php if(isset($form) && $form->{$key.'_evidence'}): ?> 
                                    <div style="color:#27ae60; font-size:11px; font-weight:600; margin-bottom:6px;">✓ Document Uploaded</div> 
                                <?php endif; ?>
                                <input type="file" name="<?php echo e($key); ?>_evidence" accept=".pdf,.jpg,.png" class="file-input">
                                <small style="color:#999; display:block; margin-top:4px;">PDF, PNG, or JPG up to 2MB</small>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <h2 style="font-size: 18px; margin-bottom: 15px; color: #5c2d2b; margin-top: 40px;">II. SUPPORT FUNCTIONS (10%)</h2>
            <table class="ipcr-table">
                <thead>
                    <tr>
                        <th class="col-title">MFOs / PAPs</th>
                        <th class="col-indicator">Success Indicator</th>
                        <th class="col-actual">Actual Accomplishments</th>
                        <th class="col-evidence">Means of Verification (MOV)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $supportRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($key = $row['key']); ?>
                        <tr>
                            <td class="col-title"><?php echo e($row['title']); ?></td>
                            <td class="col-indicator"><?php echo e($row['indicator']); ?></td>
                            <td class="col-actual">
                                <textarea name="<?php echo e($key); ?>_actual" class="textarea-actual" placeholder="Enter accomplishments..." required><?php echo e(old("{$key}_actual", $form->{$key . '_actual'} ?? '')); ?></textarea>
                            </td>
                            <td class="col-evidence">
                                <?php if(isset($form) && $form->{$key.'_evidence'}): ?> 
                                    <div style="color:#27ae60; font-size:11px; font-weight:600; margin-bottom:6px;">✓ Document Uploaded</div> 
                                <?php endif; ?>
                                <input type="file" name="<?php echo e($key); ?>_evidence" accept=".pdf,.jpg,.png" class="file-input">
                                <small style="color:#999; display:block; margin-top:4px;">PDF, PNG, or JPG up to 2MB</small>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <div style="text-align: right; padding-top: 20px; border-top: 1px solid #eee; margin-top:40px;">
                <button type="submit" name="save_type" value="draft" style="padding: 12px 24px; background: #2980b9; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight:600; margin-right: 10px;">Save Draft</button>
                <button type="submit" name="save_type" value="submit" style="padding: 12px 24px; background: #27ae60; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight:600;" onclick="return confirm('Submit this form to your Program Head? Portfolios cannot be altered while pending review.')">Submit to Portfolio Review</button>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/ipcr/shared-form.blade.php ENDPATH**/ ?>