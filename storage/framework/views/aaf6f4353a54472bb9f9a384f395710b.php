

<?php $__env->startSection('title', 'Form Templates Configuration'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section content-section active">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 15px;">
            <div>
                <h1 style="margin: 0; font-size: 24px; color: #2c3e50;">Form templates</h1>
                <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 14px;">Configure OPCR and IPCR structures, default MFOs, and KPI weightings.</p>
            </div>
            <div>
                <button style="padding: 10px 20px; background: #27ae60; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;" onclick="alert('Template settings saved successfully. System will apply these to the next evaluation cycle.')">Save Changes</button>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; align-items: stretch;">
            
            <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
                <div style="background: #2c3e50; padding: 15px; color: white;">
                    <h3 style="margin: 0; font-size: 16px;">OPCR Configuration</h3>
                </div>
                <div style="padding: 20px; flex-grow: 1;">
                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">KPI Weight Distribution</label>
                        <select style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            <option>90% Core / 10% Support</option>
                            <option>80% Core / 20% Support</option>
                            <option>70% Core / 30% Support</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">Default Core MFO 1</label>
                        <textarea style="width: 100%; height: 60px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; resize: vertical;">Complete processing of all the requirements for recruitment and selection of the needed faculty and staff</textarea>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">Default Core MFO 2</label>
                        <textarea style="width: 100%; height: 60px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; resize: vertical;">PLACEMENT: Induction & Orientation</textarea>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">Row Configuration</label>
                        <div style="display: flex; gap: 10px;">
                            <select style="width: 60px; padding: 5px; border: 1px solid #ccc; border-radius: 4px;">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3" selected>3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select> <span style="line-height: 28px; font-size: 13px;">Core Rows</span>
                            
                            <select style="width: 60px; padding: 5px; border: 1px solid #ccc; border-radius: 4px; margin-left: 10px;">
                                <option value="1">1</option>
                                <option value="2" selected>2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select> <span style="line-height: 28px; font-size: 13px;">Support Rows</span>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
                <div style="background: #34495e; padding: 15px; color: white;">
                    <h3 style="margin: 0; font-size: 16px;">IPCR Configuration</h3>
                </div>
                <div style="padding: 20px; flex-grow: 1;">
                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">KPI Weight Distribution</label>
                        <select style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            <option>90% Core / 10% Support</option>
                            <option selected>80% Core / 20% Support</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">Rating Scale Definition</label>
                        <ul style="font-size: 13px; color: #555; padding-left: 20px; margin-top: 5px;">
                            <li><strong>5:</strong> Outstanding (130% and above)</li>
                            <li><strong>4:</strong> Very Satisfactory (115% - 129%)</li>
                            <li><strong>3:</strong> Satisfactory (100% - 114%)</li>
                            <li><strong>2:</strong> Unsatisfactory (51% - 99%)</li>
                            <li><strong>1:</strong> Poor (50% or below)</li>
                        </ul>
                        <button style="font-size: 12px; padding: 4px 8px; background: #eee; border: 1px solid #ccc; border-radius: 4px; cursor: pointer;">Edit Scale</button>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="font-weight: bold; font-size: 13px; color: #555; display: block; margin-bottom: 5px;">Row Configuration</label>
                        <div style="display: flex; gap: 10px;">
                            <select style="width: 60px; padding: 5px; border: 1px solid #ccc; border-radius: 4px;">
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5" selected>5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                            </select> <span style="line-height: 28px; font-size: 13px;">Core Rows</span>
                            
                            <select style="width: 60px; padding: 5px; border: 1px solid #ccc; border-radius: 4px; margin-left: 10px;">
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6" selected>6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                            </select> <span style="line-height: 28px; font-size: 13px;">Support Rows</span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/admin/templates.blade.php ENDPATH**/ ?>