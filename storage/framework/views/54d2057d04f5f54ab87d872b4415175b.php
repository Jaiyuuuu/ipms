
<?php $__env->startSection('title', 'Create OPCR'); ?>
<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <style>
            .ipcr-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 12px; background: white; }
            .ipcr-table th { background: #5c2d2b; color: white; padding: 10px 8px; border: 1px solid #ddd; text-align: left; text-transform: uppercase; }
            .ipcr-table td { padding: 8px; border: 1px solid #ddd; vertical-align: top; }
            .textarea-input { width: 100%; height: 75px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; resize: vertical; font-size: 12px; font-family: inherit; }
            .text-input { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; font-family: inherit; }
        </style>

        <div class="dashboard-top">
            <h1>Office Performance Commitment & Review (OPCR)</h1>
            <p>Declare your core and support targets. Official ratings (Q, E, T) will be applied by your superior.</p>
        </div>

        <form method="POST" action="<?php echo e(route(Auth::user()->role . '.opcr.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; background: white; padding: 15px; border-radius: 8px; border: 1px solid #eee;">
                <div>
                    <label style="font-weight:bold; color:#555; font-size:13px;">Office/Unit Name</label>
                    <input type="text" name="office_name" value="<?php echo e(old('office_name', 'Human Resource Management Office (HRMO)')); ?>" class="text-input" required>
                </div>
                <div>
                    <label style="font-weight:bold; color:#555; font-size:13px;">Evaluation Period</label>
                    <input type="text" name="period" value="<?php echo e(old('period', 'January - June 2026')); ?>" class="text-input" required>
                </div>
            </div>

            <table class="ipcr-table">
                <thead>
                    <tr>
                        <th style="width: 16%;">Functions</th>
                        <th style="width: 22%;">Success Indicator (Target + Measure)</th>
                        <th style="width: 8%;">Allotted Budget</th>
                        <th style="width: 14%;">Division/Individual Accountable</th>
                        <th style="width: 25%;">Actual Accomplishment</th>
                        <th style="width: 15%;">MOV (Evidence)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="6" style="background:#e3f2fd; font-weight:bold; color:#154360; text-transform: uppercase;">Administrative Efficiency & Good Governance - Core Functions</td></tr>
                    
                    <!-- Core 1 -->
                    <tr>
                        <td><textarea name="core_1_mfo" class="textarea-input" required><?php echo e(old('core_1_mfo', 'Complete processing of all the requirements for recruitment and selection of the needed faculty and staff')); ?></textarea></td>
                        <td><textarea name="core_1_indicator" class="textarea-input" required><?php echo e(old('core_1_indicator', '100% of the requests/requirement for recruitment and selection of needed faculty and staff are processed.')); ?></textarea></td>
                        <td><input type="text" name="core_1_budget" value="<?php echo e(old('core_1_budget', 'None')); ?>" class="text-input"></td>
                        <td><input type="text" name="core_1_accountable" value="<?php echo e(old('core_1_accountable', 'HRMO & Staff')); ?>" class="text-input" required></td>
                        <td><textarea name="core_1_actual" class="textarea-input" required><?php echo e(old('core_1_actual', '100% of request/requirements for recruitment and selection of faculty and staff were processed.')); ?></textarea></td>
                        <td><input type="file" name="core_1_evidence" style="font-size: 11px;"></td>
                    </tr>

                    <!-- Core 2 -->
                    <tr>
                        <td><textarea name="core_2_mfo" class="textarea-input" required><?php echo e(old('core_2_mfo', 'PLACEMENT: Induction & Orientation')); ?></textarea></td>
                        <td><textarea name="core_2_indicator" class="textarea-input" required><?php echo e(old('core_2_indicator', '100% of newly hired faculty and staff were inducted and underwent orientation process')); ?></textarea></td>
                        <td><input type="text" name="core_2_budget" value="<?php echo e(old('core_2_budget', 'None')); ?>" class="text-input"></td>
                        <td><input type="text" name="core_2_accountable" value="<?php echo e(old('core_2_accountable', 'HRMO & Staff')); ?>" class="text-input" required></td>
                        <td><textarea name="core_2_actual" class="textarea-input" required><?php echo e(old('core_2_actual', '100% of newly hired faculty and staff were inducted and underwent orientation process.')); ?></textarea></td>
                        <td><input type="file" name="core_2_evidence" style="font-size: 11px;"></td>
                    </tr>

                    <!-- Core 3 -->
                    <tr>
                        <td><textarea name="core_3_mfo" class="textarea-input" required><?php echo e(old('core_3_mfo', 'PLACEMENT: Recruitment')); ?></textarea></td>
                        <td><textarea name="core_3_indicator" class="textarea-input" required><?php echo e(old('core_3_indicator', '100% of applicants were evaluated and interviewed.')); ?></textarea></td>
                        <td><input type="text" name="core_3_budget" value="<?php echo e(old('core_3_budget', 'None')); ?>" class="text-input"></td>
                        <td><input type="text" name="core_3_accountable" value="<?php echo e(old('core_3_accountable', 'HRMO & Staff')); ?>" class="text-input" required></td>
                        <td><textarea name="core_3_actual" class="textarea-input" required><?php echo e(old('core_3_actual', '100% of qualified applicants were hired.')); ?></textarea></td>
                        <td><input type="file" name="core_3_evidence" style="font-size: 11px;"></td>
                    </tr>

                    <tr><td colspan="6" style="background:#e3f2fd; font-weight:bold; color:#154360; text-transform: uppercase;">Support Functions</td></tr>
                    
                    <!-- Support 1 -->
                    <tr>
                        <td><textarea name="supp_1_mfo" class="textarea-input" required><?php echo e(old('supp_1_mfo', 'Attendance in school activities')); ?></textarea></td>
                        <td><textarea name="supp_1_indicator" class="textarea-input" required><?php echo e(old('supp_1_indicator', '100% attendance in the University meetings and other school activities')); ?></textarea></td>
                        <td><input type="text" name="supp_1_budget" value="<?php echo e(old('supp_1_budget', 'None')); ?>" class="text-input"></td>
                        <td><input type="text" name="supp_1_accountable" value="<?php echo e(old('supp_1_accountable', 'HRMO & Staff')); ?>" class="text-input" required></td>
                        <td><textarea name="supp_1_actual" class="textarea-input" required><?php echo e(old('supp_1_actual', '100% attendance and participation in University meetings and other school activities and arrived 45 minutes before the program')); ?></textarea></td>
                        <td><input type="file" name="supp_1_evidence" style="font-size: 11px;"></td>
                    </tr>

                    <!-- Support 2 -->
                    <tr>
                        <td><textarea name="supp_2_mfo" class="textarea-input" required><?php echo e(old('supp_2_mfo', 'Submission of SALN')); ?></textarea></td>
                        <td><textarea name="supp_2_indicator" class="textarea-input" required><?php echo e(old('supp_2_indicator', 'SALN will be submitted to HRM Office last week of March; 100% accurate')); ?></textarea></td>
                        <td><input type="text" name="supp_2_budget" value="<?php echo e(old('supp_2_budget', 'None')); ?>" class="text-input"></td>
                        <td><input type="text" name="supp_2_accountable" value="<?php echo e(old('supp_2_accountable', 'HRMO & Staff')); ?>" class="text-input" required></td>
                        <td><textarea name="supp_2_actual" class="textarea-input" required><?php echo e(old('supp_2_actual', 'SALN prepared and submitted to HRM Office 2nd week of February, 2026')); ?></textarea></td>
                        <td><input type="file" name="supp_2_evidence" style="font-size: 11px;"></td>
                    </tr>
                </tbody>
            </table>
            
            <div style="text-align: right; padding-top: 10px;">
                <button type="submit" name="save_type" value="draft" style="padding: 12px 24px; background: #95a5a6; color: white; border: none; border-radius: 4px; font-weight:bold; margin-right:10px;">Save Draft</button>
                <button type="submit" name="save_type" value="submit" style="padding: 12px 24px; background: #27ae60; color: white; border: none; border-radius: 4px; font-weight:bold;">Submit OPCR for Review</button>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/opcr/shared-form.blade.php ENDPATH**/ ?>