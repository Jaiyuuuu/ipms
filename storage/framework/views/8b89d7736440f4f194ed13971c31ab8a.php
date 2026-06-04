<?php $__env->startSection('title', 'Admin IPCR Records'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Admin IPCR Records</h1>
            <p>Manage all IPCR records across faculty, Program Head, and Dean approvals.</p>
        </div>

        <div style="margin-bottom: 20px; display: flex; align-items: center;">
            <span style="font-size: 18px; margin-right: 10px;">🔍</span>
            <input type="text" id="tableSearch" onkeyup="filterTable()" placeholder="Search records by faculty name, period, or status..." style="width: 100%; max-width: 400px; padding: 12px 15px; border: 1px solid #bdc3c7; border-radius: 6px; font-size: 14px; outline: none; transition: border-color 0.2s;">
        </div>

        <script>
            function filterTable() {
                const input = document.getElementById("tableSearch");
                const filter = input.value.toLowerCase();
                const table = document.querySelector("table");
                const tr = table.getElementsByTagName("tr");

                for (let i = 1; i < tr.length; i++) {
                    let row = tr[i];
                    let textContent = row.textContent || row.innerText;
                    
                    if (textContent.toLowerCase().indexOf(filter) > -1) {
                        row.style.display = ""; 
                    } else {
                        row.style.display = "none"; 
                    }
                }
            }
        </script>

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Program Head</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Dean</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->faculty_name); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->period ?? 'N/A'); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->status); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e($form->final_rating); ?>%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e(optional($form->programHeadReviewer)->name ?? 'N/A'); ?></td>
                        <td style="padding:12px; border-bottom:1px solid #eee;"><?php echo e(optional($form->deanReviewer)->name ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="padding:12px; text-align:center; color:#555;">No IPCR records available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/admin/ipcr/index.blade.php ENDPATH**/ ?>