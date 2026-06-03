<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPMS Dashboard</title>
    <style>
        *{ margin:0; padding:0; box-sizing:border-box; }
        body{ font-family:'Segoe UI',sans-serif; background:#f4f6f9; color:#333; }
        .sidebar{ position:fixed; left:0; top:0; width:270px; height:100vh; background:linear-gradient(180deg, #5c2d2b, #7a4441); padding:30px 20px; color:white; box-shadow:5px 0 20px rgba(0,0,0,0.1); overflow-y:auto; }
        .sidebar-header{ display:flex; align-items:center; justify-content:space-between; margin-bottom:8px; }
        .sidebar h2{ font-size:30px; margin-bottom:0; flex:1; }
        .sidebar p{ color:#f5cccc; margin-bottom:35px; font-size:14px; }
        .sidebar ul{ list-style:none; }
        .sidebar ul li{ margin-bottom:12px; }
        .sidebar ul li a{ display:flex; align-items:center; gap:12px; color:rgba(255,255,255,0.8); text-decoration:none; font-size:16px; padding:12px 16px; border-radius:8px; transition:all 0.3s ease; }
        .sidebar ul li a:hover, .sidebar ul li a.active{ background:rgba(255,255,255,0.1); color:white; font-weight:600; }
        .main-content{ margin-left:270px; padding:40px; min-height:100vh; }
        .dashboard-top{ display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:40px; flex-wrap:wrap; gap:20px; }
        .dashboard-top h1{ font-size:32px; color:#2c3e50; }
        .dashboard-top p{ color:#7f8c8d; margin-top:8px; font-size:16px; }
        .cards{ display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom:40px; }
        .card{ background:white; padding:24px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.03); border:1px solid rgba(0,0,0,0.05); transition:transform 0.3s ease; }
        .card:hover{ transform:translateY(-5px); }
        .card h3{ color:#7f8c8d; font-size:14px; text-transform:uppercase; letter-spacing:1px; margin-bottom:12px; }
        .card p{ font-size:36px; font-weight:bold; color:#5c2d2b; }
        .section{ display:none; background:white; padding:30px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.03); margin-bottom:30px; }
        .section.active{ display:block; animation:fadeIn 0.4s ease forwards; }
        .section h2{ color:#2c3e50; margin-bottom:20px; font-size:24px; border-bottom:2px solid #f0f2f5; padding-bottom:10px; }
        .section p{ color:#555; line-height:1.6; margin-bottom:16px; }
        .section ul{ margin-left:20px; color:#555; line-height:1.8; }
        .settings-box p{ background:#f8f9fa; padding:15px 20px; border-radius:8px; margin-bottom:12px; border:1px solid #eee; display:flex; align-items:center; gap:10px; color:#444; }
        .alert{ padding:15px 20px; border-radius:8px; margin-bottom:24px; font-weight:500; }
        .alert.success{ background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; }
        .card-link{ text-decoration:none; display:block; color:inherit; cursor:pointer; }
        .card-link:hover{ box-shadow:0 8px 25px rgba(0,0,0,0.08); }
        .card-link h3{ color:#5c2d2b; }
        .card-link p{ font-size:20px; margin-top:8px; color:#333; }
        
        .notification-bell { position: relative; background: none; border: none; font-size: 24px; cursor: pointer; color: white; padding: 5px; }
        .notification-badge { position: absolute; top: -2px; right: -2px; background: #e74c3c; color: white; font-size: 11px; font-weight: bold; padding: 2px 6px; border-radius: 10px; border: 2px solid #5c2d2b; }
        .notification-dropdown { position: absolute; top: 40px; right: 0; width: 320px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: none; flex-direction: column; z-index: 1000; overflow: hidden; color: #333; }
        .notification-dropdown.active { display: flex; animation: slideDown 0.3s ease; }
        .notification-dropdown-header { padding: 15px; border-bottom: 1px solid #eee; font-weight: bold; background: #f8f9fa; color: #5c2d2b; }
        .notification-item { padding: 15px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s; }
        .notification-item:hover { background: #f4f6f9; }
        .notification-item:last-child { border-bottom: none; }
        .notification-item-title { font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #2c3e50; }
        .notification-item-text { font-size: 13px; color: #7f8c8d; margin-bottom: 6px; }
        .notification-item-time { font-size: 11px; color: #aaa; }
        
        @keyframes fadeIn{ from{opacity:0; transform:translateY(10px);} to{opacity:1; transform:translateY(0);} }
        @keyframes slideDown{ from{opacity:0; transform:translateY(-10px);} to{opacity:1; transform:translateY(0);} }
        @media (max-width:768px){
            .sidebar{ transform:translateX(-100%); z-index:100; transition:transform 0.3s ease; }
            .sidebar.open{ transform:translateX(0); }
            .main-content{ margin-left:0; padding:20px; }
            .dashboard-top{ flex-direction:column; align-items:flex-start; }
            .notification-dropdown { left: 0; right: auto; }
        }
    </style>
</head>
<body>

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

    <script>
        // Notification Bell Functions ONLY. 
        // Intercepts are removed to allow Laravel routing to work properly.
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('active');
        }

        // Close notification dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const notificationBell = document.getElementById('notificationBell');
            const notificationDropdown = document.getElementById('notificationDropdown');
            
            if (notificationBell && notificationDropdown && !notificationBell.contains(event.target) && !notificationDropdown.contains(event.target)) {
                notificationDropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>