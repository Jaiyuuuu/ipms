<div class="sidebar" style="display: flex; flex-direction: column; height: 100vh;">
    
    <?php 
        $role = Auth::check() ? Auth::user()->role : 'guest'; 
    ?>

    <div class="sidebar-brand" style="padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <?php if($role === 'faculty'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #f1c40f; font-weight: bold; margin-bottom: 4px;">Faculty Portal</div>
        <?php elseif($role === 'head'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #3498db; font-weight: bold; margin-bottom: 4px;">Program Head Portal</div>
        <?php elseif($role === 'dean'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #9b59b6; font-weight: bold; margin-bottom: 4px;">College Dean Portal</div>
        <?php elseif($role === 'vp'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #e67e22; font-weight: bold; margin-bottom: 4px;">VP Portal</div>
        <?php elseif($role === 'president'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #c0392b; font-weight: bold; margin-bottom: 4px;">Office of the President</div>
        <?php elseif($role === 'hr'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #2ecc71; font-weight: bold; margin-bottom: 4px;">Human Resources</div>
        <?php elseif($role === 'supervisor'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #1abc9c; font-weight: bold; margin-bottom: 4px;">Supervisor Portal</div>
        <?php elseif($role === 'staff'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #9b59b6; font-weight: bold; margin-bottom: 4px;">Staff Portal</div>
        <?php elseif($role === 'director'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #34495e; font-weight: bold; margin-bottom: 4px;">Director Portal</div>
        <?php elseif($role === 'it'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #00adb5; font-weight: bold; margin-bottom: 4px;">IT Operations</div>
        <?php elseif($role === 'admin'): ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #e74c3c; font-weight: bold; margin-bottom: 4px;">System Administrator</div>
        <?php else: ?>
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #ecf0f1; font-weight: bold; margin-bottom: 4px;">IPMS Portal</div>
        <?php endif; ?>
        
        <h2 style="color: white; margin: 0; font-size: 20px;">IPMS</h2>
        <small style="color: #ccc; font-size: 12px;">University of Antique</small>
    </div>

    <ul class="sidebar-menu" style="list-style: none; padding: 0; margin-top: 20px; flex-grow: 1;">
        <?php switch($role):
            
            case ('head'): ?>
                <li><a href="<?php echo e(route('head.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('head.dashboard') ? '4px solid #3498db' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('head.opcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('head.opcr.*') ? '4px solid #3498db' : '4px solid transparent'); ?>;">Program OPCR</a></li>
                <li><a href="<?php echo e(route('head.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('head.ipcr.index') ? '4px solid #3498db' : '4px solid transparent'); ?>;">Review Faculty IPCRs</a></li>
                <?php break; ?>

            <?php case ('dean'): ?>
                <li><a href="<?php echo e(route('dean.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('dean.dashboard') ? '4px solid #9b59b6' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('dean.opcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('dean.opcr.*') ? '4px solid #9b59b6' : '4px solid transparent'); ?>;">College OPCR</a></li>
                <li><a href="<?php echo e(route('dean.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('dean.ipcr.index') ? '4px solid #9b59b6' : '4px solid transparent'); ?>;">Endorse IPCRs</a></li>
                <?php break; ?>
                
            <?php case ('director'): ?>
                <li><a href="<?php echo e(route('director.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('director.dashboard') ? '4px solid #34495e' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('director.opcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('director.opcr.*') ? '4px solid #34495e' : '4px solid transparent'); ?>;">Directorate OPCR</a></li>
                <li><a href="<?php echo e(route('director.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('director.ipcr.index') ? '4px solid #34495e' : '4px solid transparent'); ?>;">Endorse Staff IPCRs</a></li>
                <?php break; ?>

            <?php case ('vp'): ?>
                <li><a href="<?php echo e(route('vp.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('vp.dashboard') ? '4px solid #e67e22' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('vp.opcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('vp.opcr.my_forms') ? '4px solid #e67e22' : '4px solid transparent'); ?>;">VP Office OPCR</a></li>
                <li><a href="<?php echo e(route('vp.opcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('vp.opcr.index') ? '4px solid #e67e22' : '4px solid transparent'); ?>;">Rate Subordinate OPCRs</a></li>
                <?php break; ?>

            <?php case ('president'): ?>
                <li><a href="<?php echo e(route('president.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('president.dashboard') ? '4px solid #c0392b' : '4px solid transparent'); ?>;">Executive Dashboard</a></li>
                <li><a href="<?php echo e(route('president.opcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('president.opcr.my_forms') ? '4px solid #c0392b' : '4px solid transparent'); ?>;">University OPCR</a></li>
                <li><a href="<?php echo e(route('president.opcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('president.opcr.index') ? '4px solid #c0392b' : '4px solid transparent'); ?>;">Executive Approvals</a></li>
                <?php break; ?>

            <?php case ('supervisor'): ?>
                <li><a href="<?php echo e(route('supervisor.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('supervisor.dashboard') ? '4px solid #1abc9c' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('supervisor.ipcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('supervisor.ipcr.my_forms') ? '4px solid #1abc9c' : '4px solid transparent'); ?>;">My IPCR Submissions</a></li>
                <li><a href="<?php echo e(route('supervisor.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('supervisor.ipcr.index') ? '4px solid #1abc9c' : '4px solid transparent'); ?>;">Review Staff IPCRs</a></li>
                <?php break; ?>

            <?php case ('staff'): ?>
                <li><a href="<?php echo e(route('staff.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('staff.dashboard') ? '4px solid #9b59b6' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('staff.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('staff.ipcr.*') ? '4px solid #9b59b6' : '4px solid transparent'); ?>;">My IPCR Submissions</a></li>
                <?php break; ?>

            <?php case ('it'): ?>
                <li><a href="<?php echo e(route('it.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('it.dashboard') ? '4px solid #00adb5' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('it.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('it.ipcr.*') ? '4px solid #00adb5' : '4px solid transparent'); ?>;">My IPCR Submissions</a></li>
                
                
                <?php break; ?>

            <?php case ('faculty'): ?>
                <li><a href="<?php echo e(route('faculty.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('faculty.dashboard') ? '4px solid #f1c40f' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('faculty.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('faculty.ipcr.*') ? '4px solid #f1c40f' : '4px solid transparent'); ?>;">My IPCR Submissions</a></li>
                <?php break; ?>

            <?php case ('hr'): ?>
                <li><a href="<?php echo e(route('hr.dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('hr.dashboard') ? '4px solid #2ecc71' : '4px solid transparent'); ?>;">Overview Dashboard</a></li>
                <li><a href="<?php echo e(route('hr.ipcr.my_forms')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('hr.ipcr.my_forms') ? '4px solid #2ecc71' : '4px solid transparent'); ?>;">My IPCR Submissions</a></li>
                <li><a href="<?php echo e(route('hr.ipcr.index')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('hr.ipcr.index') ? '4px solid #2ecc71' : '4px solid transparent'); ?>;">IPCR Archives</a></li>
                
                
                <?php break; ?>

            <?php case ('admin'): ?>
                <li style="color: #95a5a6; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 15px 20px 5px; font-weight: bold;">Overview</li>
                <li><a href="<?php echo e(route('admin.dashboard')); ?>" style="display: block; padding: 10px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('admin.dashboard') ? '4px solid #e74c3c' : '4px solid transparent'); ?>;">Dashboard</a></li>
                
                <li style="color: #95a5a6; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 15px 20px 5px; font-weight: bold;">Configuration</li>
                <li><a href="<?php echo e(route('admin.templates')); ?>" style="display: block; padding: 10px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('admin.templates') ? '4px solid #e74c3c' : '4px solid transparent'); ?>;">Form templates</a></li>

                <li style="color: #95a5a6; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 15px 20px 5px; font-weight: bold;">Records</li>
                <li><a href="<?php echo e(route('admin.ipcr.index')); ?>" style="display: block; padding: 10px 20px; color: white; text-decoration: none; border-left: <?php echo e(request()->routeIs('admin.ipcr.*') ? '4px solid #e74c3c' : '4px solid transparent'); ?>;">All IPCR forms</a></li>

                
                <?php break; ?>
                
            <?php default: ?>
                <li><a href="<?php echo e(route('dashboard')); ?>" style="display: block; padding: 12px 20px; color: white; text-decoration: none; border-left: 4px solid transparent;">My Dashboard</a></li>
        <?php endswitch; ?>
    </ul>

    <div style="padding: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
        <?php $unread = auth()->check() ? auth()->user()->unreadNotifications : collect(); ?>
        
        <button id="notificationBell" style="background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center; width: 100%; padding: 10px 0; margin-bottom: 10px; font-size: 16px;">
            <span style="font-size: 18px; margin-right: 10px;">🔔</span> Notifications
            <?php if($unread->count() > 0): ?>
                <span style="background: #e74c3c; color: white; border-radius: 50%; padding: 2px 6px; font-size: 11px; margin-left: auto; border: 1px solid #5c2d2b;"><?php echo e($unread->count()); ?></span>
            <?php endif; ?>
        </button>
        
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="display: flex; align-items: center; color: #e74c3c; text-decoration: none; font-weight: bold; padding: 10px 0; font-size: 16px;">
            <span style="margin-right: 10px; font-size: 18px;">🚪</span> Logout
        </a>
        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none;"><?php echo csrf_field(); ?></form>
    </div>
</div>

<div id="notificationDropdown" style="display: none; position: fixed; bottom: 80px; left: 20px; width: 320px; background: white; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); z-index: 999999; overflow: hidden; border: 1px solid #ddd;">
    <div style="background: #2c3e50; color: white; padding: 12px 15px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
        <span>Notifications</span>
        
        <?php if($unread->count() > 0): ?>
            <form action="<?php echo e(route('notifications.read')); ?>" method="POST" style="margin: 0;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background: none; border: none; color: #3498db; font-size: 11px; text-decoration: none; cursor: pointer; padding: 0; font-weight: bold;">Mark all read</button>
            </form>
        <?php endif; ?>
    </div>
    
    <div style="max-height: 300px; overflow-y: auto;">
        <?php $__empty_1 = true; $__currentLoopData = auth()->check() ? auth()->user()->notifications->take(30) : []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('notifications.click', $notification->id)); ?>" style="display: block; padding: 12px 15px; border-bottom: 1px solid #eee; text-decoration: none; color: #333; background: <?php echo e($notification->read_at === null ? '#f8f9fa' : 'white'); ?>; transition: background 0.2s;">
                <div style="font-size: 13px; line-height: 1.4;">
                    <?php if($notification->read_at === null): ?> 
                        <span style="display:inline-block; width:8px; height:8px; background:#e74c3c; border-radius:50%; margin-right:5px;"></span> 
                    <?php endif; ?>
                    <?php echo e($notification->data['message'] ?? 'New system notification'); ?>

                </div>
                <div style="font-size: 11px; color: #95a5a6; margin-top: 5px;">
                    <?php echo e($notification->created_at->diffForHumans()); ?>

                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding: 20px; text-align: center; color: #7f8c8d; font-size: 13px;">
                You have no notifications.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // This script ensures the dropdown opens and closes perfectly when the bell is clicked
    document.addEventListener('DOMContentLoaded', function() {
        const bell = document.getElementById('notificationBell');
        const dropdown = document.getElementById('notificationDropdown');
        
        if(bell && dropdown) {
            bell.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
            });
            
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && e.target !== bell && !bell.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });
        }
    });
</script><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/components/sidebar.blade.php ENDPATH**/ ?>