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
            .ipcr-table th { background: #5c2d2b; color: white; padding: 12px; border: 1px solid #ddd; text-align: center; }
            .ipcr-table td { padding: 10px; border: 1px solid #ddd; vertical-align: top; }
            .col-title { width: 20%; font-weight: 600; background: #fdfdfd; }
            .col-indicator { width: 25%; background: #fdfdfd; }
            .col-actual { width: 20%; }
            .col-evidence { width: 10%; text-align: center; }
            .col-rating { width: 15%; text-align: center; }
            .rating-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 4px; margin-bottom: 4px; }
            .rating-header { font-weight: bold; font-size: 12px; color: #555; text-align: center; }
            .rating-input { width: 100%; padding: 6px; text-align: center; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
            input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
            input[type=number] { -moz-appearance: textfield; }
            .rating-average { background: #eee; font-weight: bold; padding: 6px; text-align: center; border-radius: 4px; margin-top: 4px; font-size: 13px; }
            .textarea-actual { width: 100%; height: 80px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; resize: vertical; }
            .summary-table { width: 50%; max-width: 400px; border-collapse: collapse; margin-left: auto; background: white; margin-bottom: 30px; }
            .summary-table th { background: #f4f6f9; padding: 10px; text-align: left; border: 1px solid #ddd; color: #333; }
            .summary-table td { padding: 10px; border: 1px solid #ddd; font-weight: bold; text-align: right; }
        </style>

        <div class="dashboard-top">
            <h1><?php echo e($action === 'create' ? 'Create New IPCR' : 'Edit IPCR'); ?></h1>
            <p>Provide accomplishments, upload evidence (PDF, JPG, PNG), and input self-ratings.</p>
        </div>

        <?php if($errors->any()): ?>
            <div style="background:#ffebee; color:#c62828; padding:15px; margin-bottom:20px; border-radius:8px;">
                <ul style="margin-left: 20px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($error); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e($action === 'create' ? route('faculty.ipcr.store') : route('faculty.ipcr.update', $form)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; background: #fdfdfd; padding: 20px; border: 1px solid #eee; border-radius: 8px;">
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label style="font-weight: 600; font-size: 13px;">Evaluation Period</label>
                    <input type="text" name="period" value="<?php echo e(old('period', $form->period ?? 'January - June 2026')); ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                </div>
            </div>

            <h2 style="font-size: 18px; margin-bottom: 10px; color: #5c2d2b;">I. CORE FUNCTIONS (90%)</h2>
            <table class="ipcr-table">
                <thead>
                    <tr>
                        <th class="col-title">MFOs / PAPs</th>
                        <th class="col-indicator">Success Indicator</th>
                        <th class="col-actual">Actual Accomplishments</th>
                        <th class="col-evidence">Evidence</th>
                        <th class="col-rating">Self-Rating (1-5)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $coreRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($key = $row['key']); ?>
                        <tr>
                            <td class="col-title"><?php echo e($row['title']); ?></td>
                            <td class="col-indicator"><?php echo e($row['indicator']); ?></td>
                            <td class="col-actual"><textarea name="<?php echo e($key); ?>_actual" class="textarea-actual"><?php echo e(old("{$key}_actual", $form->{$key . '_actual'})); ?></textarea></td>
                            <td class="col-evidence">
                                <?php if(isset($form) && $form->{$key.'_evidence'}): ?> <div style="color:#27ae60; font-size:11px; margin-bottom:4px;">Attached</div> <?php endif; ?>
                                <input type="file" name="<?php echo e($key); ?>_evidence" accept=".pdf,.jpg,.png" style="width:100%; font-size:11px;">
                            </td>
                            <td class="col-rating">
                                <div class="rating-grid">
                                    <div class="rating-header">Q</div><div class="rating-header">E</div><div class="rating-header">T</div>
                                    <input id="<?php echo e($key); ?>_q" class="rating-input" type="number" min="1" max="5" name="<?php echo e($key); ?>_q" value="<?php echo e(old("{$key}_q", $form->{$key . '_q'})); ?>" required />
                                    <input id="<?php echo e($key); ?>_e" class="rating-input" type="number" min="1" max="5" name="<?php echo e($key); ?>_e" value="<?php echo e(old("{$key}_e", $form->{$key . '_e'})); ?>" required />
                                    <input id="<?php echo e($key); ?>_t" class="rating-input" type="number" min="1" max="5" name="<?php echo e($key); ?>_t" value="<?php echo e(old("{$key}_t", $form->{$key . '_t'})); ?>" required />
                                </div>
                                <div class="rating-average" id="<?php echo e($key); ?>_avg_display">Ave: 0.00</div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <h2 style="font-size: 18px; margin-bottom: 10px; color: #5c2d2b; margin-top: 40px;">II. SUPPORT FUNCTIONS (10%)</h2>
            <table class="ipcr-table">
                <thead>
                    <tr>
                        <th class="col-title">MFOs / PAPs</th>
                        <th class="col-indicator">Success Indicator</th>
                        <th class="col-actual">Actual Accomplishments</th>
                        <th class="col-evidence">Evidence</th>
                        <th class="col-rating">Self-Rating (1-5)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $supportRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($key = $row['key']); ?>
                        <tr>
                            <td class="col-title"><?php echo e($row['title']); ?></td>
                            <td class="col-indicator"><?php echo e($row['indicator']); ?></td>
                            <td class="col-actual"><textarea name="<?php echo e($key); ?>_actual" class="textarea-actual"><?php echo e(old("{$key}_actual", $form->{$key . '_actual'})); ?></textarea></td>
                            <td class="col-evidence">
                                <?php if(isset($form) && $form->{$key.'_evidence'}): ?> <div style="color:#27ae60; font-size:11px; margin-bottom:4px;">Attached</div> <?php endif; ?>
                                <input type="file" name="<?php echo e($key); ?>_evidence" accept=".pdf,.jpg,.png" style="width:100%; font-size:11px;">
                            </td>
                            <td class="col-rating">
                                <div class="rating-grid">
                                    <div class="rating-header">Q</div><div class="rating-header">E</div><div class="rating-header">T</div>
                                    <input id="<?php echo e($key); ?>_q" class="rating-input" type="number" min="1" max="5" name="<?php echo e($key); ?>_q" value="<?php echo e(old("{$key}_q", $form->{$key . '_q'})); ?>" required />
                                    <input id="<?php echo e($key); ?>_e" class="rating-input" type="number" min="1" max="5" name="<?php echo e($key); ?>_e" value="<?php echo e(old("{$key}_e", $form->{$key . '_e'})); ?>" required />
                                    <input id="<?php echo e($key); ?>_t" class="rating-input" type="number" min="1" max="5" name="<?php echo e($key); ?>_t" value="<?php echo e(old("{$key}_t", $form->{$key . '_t'})); ?>" required />
                                </div>
                                <div class="rating-average" id="<?php echo e($key); ?>_avg_display">Ave: 0.00</div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <table class="summary-table">
                <tr><th>Core Functions Average</th><td><input type="text" id="core_average" readonly style="border:none; text-align:right; font-weight:bold; width:100%;" value="<?php echo e(old('core_average', $form->core_average ?? '0.00')); ?>"></td></tr>
                <tr><th>Core Weighted (90%)</th><td><input type="text" id="core_weighted" readonly style="border:none; text-align:right; font-weight:bold; width:100%;" value="<?php echo e(old('core_weighted', $form->core_weighted ?? '0.00')); ?>"></td></tr>
                <tr><th>Support Average</th><td><input type="text" id="support_average" readonly style="border:none; text-align:right; font-weight:bold; width:100%;" value="<?php echo e(old('support_average', $form->support_average ?? '0.00')); ?>"></td></tr>
                <tr><th>Support Weighted (10%)</th><td><input type="text" id="support_weighted" readonly style="border:none; text-align:right; font-weight:bold; width:100%;" value="<?php echo e(old('support_weighted', $form->support_weighted ?? '0.00')); ?>"></td></tr>
                <tr><th style="font-size: 18px; color: #5c2d2b;">FINAL RATING</th><td><input type="text" id="final_rating" readonly style="border:none; text-align:right; font-weight:bold; width:100%; font-size: 18px; color: #5c2d2b;" value="<?php echo e(old('final_rating', $form->final_rating ?? '0.00')); ?>"></td></tr>
            </table>

            <div style="text-align: right; padding-top: 20px; border-top: 1px solid #eee;">
                <button type="submit" name="save_type" value="draft" style="padding: 10px 20px; background: #2980b9; color: white; border: none; border-radius: 6px; cursor: pointer; margin-right: 10px;">Save as Draft</button>
                <button type="submit" name="save_type" value="submit" style="padding: 10px 20px; background: #27ae60; color: white; border: none; border-radius: 6px; cursor: pointer;" onclick="return confirm('Submit this form to the Program Head?')">Submit for Approval</button>
            </div>
        </form>

        <script>
            const coreRows = <?php echo json_encode(array_column($coreRows, 'key')); ?>;
            const supportRows = <?php echo json_encode(array_column($supportRows, 'key')); ?>;

            function calculateTotalAverages() {
                const getRowAvg = (key) => {
                    let q = parseFloat(document.getElementById(`${key}_q`).value) || 0;
                    let e = parseFloat(document.getElementById(`${key}_e`).value) || 0;
                    let t = parseFloat(document.getElementById(`${key}_t`).value) || 0;
                    let c=0, s=0; if(q>0){s+=q;c++;} if(e>0){s+=e;c++;} if(t>0){s+=t;c++;}
                    let avg = c > 0 ? (s/c)*20 : 0;
                    document.getElementById(`${key}_avg_display`).innerText = `Ave: ${avg.toFixed(2)}`;
                    return avg;
                };

                let cSum = 0, cCount = 0, sSum = 0, sCount = 0;
                coreRows.forEach(k => { let a = getRowAvg(k); if(a>0){cSum+=a; cCount++;} });
                supportRows.forEach(k => { let a = getRowAvg(k); if(a>0){sSum+=a; sCount++;} });

                let cAvg = cCount > 0 ? (cSum/cCount) : 0;
                let sAvg = sCount > 0 ? (sSum/sCount) : 0;
                let cWeight = cAvg * 0.9;
                let sWeight = sAvg * 0.1;

                document.getElementById('core_average').value = cAvg.toFixed(2);
                document.getElementById('support_average').value = sAvg.toFixed(2);
                document.getElementById('core_weighted').value = cWeight.toFixed(2);
                document.getElementById('support_weighted').value = sWeight.toFixed(2);
                document.getElementById('final_rating').value = (cWeight + sWeight).toFixed(2);
            }

            document.querySelectorAll('.rating-input').forEach(input => {
                input.addEventListener('input', function() {
                    let val = parseInt(this.value);
                    if (val > 5) this.value = 5;
                    if (val < 1 && this.value !== "") this.value = 1;
                    calculateTotalAverages();
                });
            });
            document.addEventListener('DOMContentLoaded', calculateTotalAverages);
        </script>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/faculty/ipcr/form.blade.php ENDPATH**/ ?>