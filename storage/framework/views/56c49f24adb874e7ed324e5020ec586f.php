
<?php $__env->startSection('title', 'Rate OPCR'); ?>
<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <style>
            .ipcr-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; background: white; }
            .ipcr-table th { background: #5c2d2b; color: white; padding: 8px; border: 1px solid #ddd; text-align: left; }
            .ipcr-table td { padding: 8px; border: 1px solid #ddd; vertical-align: top; }
            .rate-input { width: 100%; padding: 5px; text-align: center; border: 1px solid #3498db; border-radius: 4px; font-weight: bold; }
            /* Remove arrows from number input */
            input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
            input[type=number] { -moz-appearance: textfield; }
        </style>

        <div class="dashboard-top" style="background: #2c3e50;">
            <h1>Evaluating: <?php echo e($form->office_name); ?></h1>
            <p>Submitted by <?php echo e($form->user->name); ?> &bull; Rate Q, E, T from 1 to 5.</p>
        </div>

        <form method="POST" action="<?php echo e(route(Auth::user()->role . '.opcr.action', $form)); ?>">
            <?php echo csrf_field(); ?>
            <table class="ipcr-table">
                <thead>
                    <tr>
                        <th style="width:20%">Functions</th>
                        <th style="width:25%">Accomplishment</th>
                        <th style="width:10%">Evidence</th>
                        <th style="width:5%">Q</th><th style="width:5%">E</th><th style="width:5%">T</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="6" style="background:#f8f9fa; font-weight:bold;">CORE FUNCTIONS</td></tr>
                    <?php for($i = 1; $i <= 3; $i++): ?>
                        <?php if($form->{"core_{$i}_mfo"}): ?>
                        <tr>
                            <td><?php echo e($form->{"core_{$i}_mfo"}); ?></td>
                            <td><?php echo e($form->{"core_{$i}_actual"}); ?></td>
                            <td><?php if($form->{"core_{$i}_evidence"}): ?> <a href="<?php echo e(Storage::url($form->{"core_{$i}_evidence"})); ?>" target="_blank" style="color:blue;">View</a> <?php else: ?> N/A <?php endif; ?></td>
                            <td><input type="number" name="core_{$i}_q" class="rate-input" min="1" max="5"></td>
                            <td><input type="number" name="core_{$i}_e" class="rate-input" min="1" max="5"></td>
                            <td><input type="number" name="core_{$i}_t" class="rate-input" min="1" max="5"></td>
                        </tr>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <tr><td colspan="6" style="background:#f8f9fa; font-weight:bold;">SUPPORT FUNCTIONS</td></tr>
                    <?php for($i = 1; $i <= 2; $i++): ?>
                        <?php if($form->{"supp_{$i}_mfo"}): ?>
                        <tr>
                            <td><?php echo e($form->{"supp_{$i}_mfo"}); ?></td>
                            <td><?php echo e($form->{"supp_{$i}_actual"}); ?></td>
                            <td><?php if($form->{"supp_{$i}_evidence"}): ?> <a href="<?php echo e(Storage::url($form->{"supp_{$i}_evidence"})); ?>" target="_blank" style="color:blue;">View</a> <?php else: ?> N/A <?php endif; ?></td>
                            <td><input type="number" name="supp_{$i}_q" class="rate-input" min="1" max="5"></td>
                            <td><input type="number" name="supp_{$i}_e" class="rate-input" min="1" max="5"></td>
                            <td><input type="number" name="supp_{$i}_t" class="rate-input" min="1" max="5"></td>
                        </tr>
                        <?php endif; ?>
                    <?php endfor; ?>
                </tbody>
            </table>

            <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 20px;">
                <label style="font-weight: bold; display: block; margin-bottom: 10px;">Executive Review Remarks & Justification:</label>
                <textarea name="reviewer_remarks" style="width: 100%; height: 80px; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required placeholder="Enter final remarks regarding this office's performance..."></textarea>
            </div>

            <div style="text-align: right;">
                <button type="submit" name="decision" value="reject" style="padding: 12px 25px; background: #e74c3c; color: white; border: none; border-radius: 4px; font-weight:bold; margin-right: 10px;" onclick="return confirm('Return this OPCR for revision?')">Return to Sender</button>
                <button type="submit" name="decision" value="approve" style="padding: 12px 25px; background: #27ae60; color: white; border: none; border-radius: 4px; font-weight:bold;" onclick="return confirm('Apply ratings and endorse this OPCR?')">Apply Ratings & Approve</button>
            </div>
        </form>
        <script>
            // Aggressive Javascript constraint to strictly enforce 1-5 ratings
            document.querySelectorAll('.rate-input').forEach(input => {
                
                // 1. Prevent typing letters like 'e', decimals, or negative signs entirely
                input.addEventListener('keydown', function(e) {
                    if (['e', 'E', '+', '-', '.'].includes(e.key)) {
                        e.preventDefault();
                    }
                });

                // 2. Instantly correct out-of-bounds numbers
                input.addEventListener('input', function() {
                    // Strip out any non-digit characters just in case
                    this.value = this.value.replace(/\D/g, ''); 
                    
                    // If they type a number greater than 5, instantly change it to 5
                    if (parseInt(this.value) > 5) this.value = 5;
                    
                    // If they type 0, instantly change it to 1
                    if (this.value === "0") this.value = 1;
                });
            });
        </script>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/opcr/review.blade.php ENDPATH**/ ?>