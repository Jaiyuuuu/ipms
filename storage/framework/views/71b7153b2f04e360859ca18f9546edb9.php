<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPMS Dashboard</title>
    <style>
        *{ margin:0; padding:0; box-sizing:border-box; }
        body{ font-family:'Segoe UI',sans-serif; background:#f4f6f9; color:#333; }
        
        /* Sidebar Styling */
        .sidebar{ position:fixed; left:0; top:0; width:270px; height:100vh; background:linear-gradient(180deg, #5c2d2b, #7a4441); color:white; box-shadow:5px 0 20px rgba(0,0,0,0.1); z-index: 100; }
        .sidebar-menu li a:hover { background:rgba(255,255,255,0.1); color:white; font-weight:600; }
        
        /* Main Content Styling */
        .main-content{ margin-left:270px; padding:40px; min-height:100vh; }
        .dashboard-top{ display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:40px; flex-wrap:wrap; gap:20px; }
        .dashboard-top h1{ font-size:32px; color:#2c3e50; }
        .dashboard-top p{ color:#7f8c8d; margin-top:8px; font-size:16px; }
        
        /* Alerts & Cards */
        .alert{ padding:15px 20px; border-radius:8px; margin-bottom:24px; font-weight:500; }
        .alert.success{ background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; }
        .card-link{ text-decoration:none; display:block; color:inherit; cursor:pointer; }
        .card-link:hover{ box-shadow:0 8px 25px rgba(0,0,0,0.08); }
        
        /* THE FIX: Floating Notification Dropdown */
        .notification-dropdown { 
            position: fixed; /* This breaks it out of the sidebar */
            bottom: 80px; 
            left: 260px; 
            width: 320px; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
            display: none; 
            flex-direction: column; 
            z-index: 9999; /* Forces it to float above everything */
            overflow: hidden; 
            color: #333; 
        }
        .notification-dropdown.active { display: flex; animation: slideUp 0.3s ease; }
        .notification-dropdown-header { padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; background: #f8f9fa; color: #5c2d2b; }
        .notification-item { padding: 15px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s; }
        .notification-item:hover { background: #f4f6f9; }
        .notification-item-title { font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #2c3e50; }
        .notification-item-text { font-size: 13px; color: #7f8c8d; margin-bottom: 6px; }
        .notification-item-time { font-size: 11px; color: #aaa; }
        
        @keyframes slideUp{ from{opacity:0; transform:translateY(10px);} to{opacity:1; transform:translateY(0);} }
    </style>
</head>
<body>

    <!-- This cleanly pulls in the Sidebar Component -->
    <?php if (isset($component)) { $__componentOriginald31f0a1d6e85408eecaaa9471b609820 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald31f0a1d6e85408eecaaa9471b609820 = $attributes; } ?>
<?php $component = App\View\Components\Sidebar::resolve(['role' => auth()->check() ? auth()->user()->role : 'guest'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Sidebar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald31f0a1d6e85408eecaaa9471b609820)): ?>
<?php $attributes = $__attributesOriginald31f0a1d6e85408eecaaa9471b609820; ?>
<?php unset($__attributesOriginald31f0a1d6e85408eecaaa9471b609820); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald31f0a1d6e85408eecaaa9471b609820)): ?>
<?php $component = $__componentOriginald31f0a1d6e85408eecaaa9471b609820; ?>
<?php unset($__componentOriginald31f0a1d6e85408eecaaa9471b609820); ?>
<?php endif; ?>

    <div class="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- The Javascript to make the Bell click work -->
    <script>
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('active');
        }

        document.addEventListener('click', function(event) {
            const notificationBell = document.getElementById('notificationBell');
            const notificationDropdown = document.getElementById('notificationDropdown');
            
            if (notificationBell && notificationDropdown && !notificationBell.contains(event.target) && !notificationDropdown.contains(event.target)) {
                notificationDropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>