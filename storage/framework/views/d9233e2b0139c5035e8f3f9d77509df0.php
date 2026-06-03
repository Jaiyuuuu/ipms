<div class="sidebar">
    <div class="sidebar-header">
        <h2>IPMS</h2>
        <div style="position:relative;">
            <?php 
                $unread = auth()->check() ? auth()->user()->unreadNotifications : collect(); 
            ?>
            
            <button class="notification-bell" id="notificationBell" onclick="toggleNotifications()">
                🔔
                <?php if($unread->count() > 0): ?>
                    <span class="notification-badge" id="notificationCount"><?php echo e($unread->count()); ?></span>
                <?php endif; ?>
            </button>
            
            <div class="notification-dropdown" id="notificationDropdown">
                <div class="notification-dropdown-header">
                    Notifications 
                </div>
                
                <?php $__empty_1 = true; $__currentLoopData = $unread; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="notification-item">
                        <div class="notification-item-title"><?php echo e($notification->data['title'] ?? 'Notice'); ?></div>
                        <div class="notification-item-text"><?php echo e($notification->data['message'] ?? ''); ?></div>
                        <div class="notification-item-time"><?php echo e($notification->created_at->diffForHumans()); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="notification-item">
                        <div class="notification-item-text">You have no new notifications.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <p>University of Antique - Main Campus</p>
    <ul>
        <?php switch($role):
            case ('admin'): ?>
                <li><a href="#" class="menu-link" data-target="users">Users</a></li>
                <li><a href="#" class="menu-link" data-target="departments">Departments</a></li>
                <li><a href="#" class="menu-link" data-target="kpis">KPIs</a></li>
                <li><a href="#" class="menu-link" data-target="evaluations">Evaluations</a></li>
                <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                <li><a href="#" class="menu-link" data-target="analytics">Analytics</a></li>
                <li><a href="#" class="menu-link" data-target="tracking">Document Tracking</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <li><a href="#" class="menu-link" data-target="audit">Audit Logs</a></li>
                <li><a href="#" class="menu-link" data-target="settings">Settings</a></li>
                <?php break; ?>

            <?php case ('dean'): ?>
                <li>
                    <a href="<?php echo e(route('dean.dashboard')); ?>" 
                       class="menu-link <?php echo e(request()->routeIs('dean.dashboard') ? 'active' : ''); ?>">
                        My Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('dean.ipcr.index')); ?>" 
                       class="menu-link <?php echo e(request()->routeIs('dean.ipcr.*') ? 'active' : ''); ?>">
                        Dean Reviews
                    </a>
                </li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Approvals</a></li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Reports</a></li>
                <?php break; ?>

            <?php case ('evaluator'): ?>
                <li><a href="#" class="menu-link" data-target="reviews">Employee Reviews</a></li>
                <li><a href="#" class="menu-link" data-target="approvals">Approvals</a></li>
                <li><a href="#" class="menu-link" data-target="monitoring">Monitoring</a></li>
                <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <?php break; ?>

            <?php case ('head'): ?>
                <li>
                    <a href="<?php echo e(route('head.dashboard')); ?>" 
                       class="menu-link <?php echo e(request()->routeIs('head.dashboard') ? 'active' : ''); ?>">
                        My Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('head.ipcr.index')); ?>" 
                       class="menu-link <?php echo e(request()->routeIs('head.ipcr.*') ? 'active' : ''); ?>">
                        Review IPCR Submissions
                    </a>
                </li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Department Objectives</a></li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Analytics & Reports</a></li>
                <?php break; ?>

            <?php case ('hr'): ?>
                <li><a href="#" class="menu-link" data-target="employees">Employee Records</a></li>
                <li><a href="#" class="menu-link" data-target="recruitment">Recruitment</a></li>
                <li><a href="#" class="menu-link" data-target="payroll">Payroll</a></li>
                <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <?php break; ?>

            <?php case ('staff'): ?>
                <li><a href="#" class="menu-link" data-target="profile">My Profile</a></li>
                <li><a href="#" class="menu-link" data-target="tasks">Tasks</a></li>
                <li><a href="#" class="menu-link" data-target="accomplishments">Accomplishments</a></li>
                <li><a href="#" class="menu-link" data-target="results">Evaluation Results</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <?php break; ?>

            <?php case ('vp'): ?>
                <li><a href="#" class="menu-link" data-target="summary">Executive Summary</a></li>
                <li><a href="#" class="menu-link" data-target="college-performance">College Performance</a></li>
                <li><a href="#" class="menu-link" data-target="approvals">Approvals</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <?php break; ?>

            <?php case ('president'): ?>
                <li><a href="#" class="menu-link" data-target="institutional-kpis">Institutional KPIs</a></li>
                <li><a href="#" class="menu-link" data-target="governance">Governance</a></li>
                <li><a href="#" class="menu-link" data-target="announcements">Announcements</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <?php break; ?>

            <?php case ('faculty'): ?>
                <li>
                    <a href="<?php echo e(route('faculty.dashboard')); ?>" 
                       class="menu-link <?php echo e(request()->routeIs('faculty.dashboard') ? 'active' : ''); ?>">
                        My Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('faculty.ipcr.index')); ?>" 
                       class="menu-link <?php echo e(request()->routeIs('faculty.ipcr.*') ? 'active' : ''); ?>">
                        Objectives & IPCR
                    </a>
                </li>
                <?php break; ?>

            <?php case ('it'): ?>
                <li><a href="#" class="menu-link" data-target="support">IT Support</a></li>
                <li><a href="#" class="menu-link" data-target="logs">System Logs</a></li>
                <li><a href="#" class="menu-link" data-target="backup">Backup</a></li>
                <li><a href="#" class="menu-link" data-target="maintenance">Maintenance</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                <?php break; ?>

            <?php default: ?>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
        <?php endswitch; ?>

        <li>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </li>
    </ul>

    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none;">
        <?php echo csrf_field(); ?>
    </form>
</div><?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/components/sidebar.blade.php ENDPATH**/ ?>