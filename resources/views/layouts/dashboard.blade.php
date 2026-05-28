<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPMS Dashboard</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Segoe UI',sans-serif;
            background:#f4f6f9;
            color:#333;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:270px;
            height:100vh;
            background:linear-gradient(180deg, #5c2d2b, #7a4441);
            padding:30px 20px;
            color:white;
            box-shadow:5px 0 20px rgba(0,0,0,0.1);
            overflow-y:auto;
        }

        .sidebar-header{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:8px;
        }

        .sidebar h2{
            font-size:30px;
            margin-bottom:0;
            flex:1;
        }

        .sidebar p{
            color:#f5cccc;
            margin-bottom:35px;
            font-size:14px;
        }

        .sidebar ul{
            list-style:none;
        }

        .sidebar ul li{
            margin-bottom:12px;
        }

        .sidebar ul li a{
            display:flex;
            align-items:center;
            gap:12px;
            padding:14px 16px;
            border-radius:14px;
            text-decoration:none;
            color:white;
            transition:.3s;
            font-size:15px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active{
            background:rgba(255,255,255,0.15);
            transform:translateX(5px);
        }

        .main{
            margin-left:270px;
            padding:30px;
        }

        .topbar{
            background:white;
            border-radius:22px;
            padding:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            margin-bottom:25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .topbar-left{
            display:flex;
            align-items:center;
            gap:20px;
            flex:1;
        }

        .topbar-content{
            flex:1;
        }

        .topbar h1{
            color:#5c2d2b;
            margin-bottom:10px;
        }

        .topbar p{
            color:#666;
        }

        .notification-bell{
            position:relative;
            width:40px;
            height:40px;
            background:rgba(255,255,255,0.15);
            border:2px solid rgba(255,255,255,0.3);
            border-radius:50%;
            cursor:pointer;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            transition:all 0.3s ease;
            box-shadow:0 2px 8px rgba(0,0,0,0.2);
            color:white;
        }

        .notification-bell:hover{
            background:rgba(255,255,255,0.25);
            border-color:rgba(255,255,255,0.5);
            transform:scale(1.1);
        }

        .notification-bell:active{
            transform:scale(0.95);
        }

        .notification-badge{
            position:absolute;
            top:-5px;
            right:-5px;
            background:#d32f2f;
            color:white;
            width:24px;
            height:24px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:12px;
            font-weight:700;
            border:2px solid white;
        }

        .notification-dropdown{
            position:fixed;
            top:100px;
            left:300px;
            width:340px;
            background:white;
            border-radius:16px;
            box-shadow:0 10px 40px rgba(0,0,0,0.15);
            display:none;
            z-index:1000;
            max-height:400px;
            overflow-y:auto;
        }

        .notification-dropdown.active{
            display:block;
        }

        .notification-dropdown-header{
            padding:16px 20px;
            border-bottom:1px solid #eee;
            font-weight:600;
            color:#5c2d2b;
        }

        .notification-item{
            padding:16px 20px;
            border-bottom:1px solid #f0f0f0;
            cursor:pointer;
            transition:background 0.2s ease;
        }

        .notification-item:hover{
            background:#f8f8f8;
        }

        .notification-item-title{
            font-weight:600;
            color:#333;
            margin-bottom:4px;
            font-size:13px;
        }

        .notification-item-text{
            color:#666;
            font-size:12px;
            line-height:1.5;
        }

        .notification-item-time{
            color:#999;
            font-size:11px;
            margin-top:6px;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
            gap:20px;
            margin-bottom:25px;
            align-items:stretch;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:22px;
            box-shadow:0 10px 25px rgba(0,0,0,0.06);
            transition:.3s;
            display:flex;
            flex-direction:column;
            min-height:100%;
            overflow:hidden;
            word-wrap:break-word;
            overflow-wrap:break-word;
        }

        .card-link{
            display:block;
            text-decoration:none;
            color:inherit;
        }

        .card:hover{
            transform:translateY(-5px);
            box-shadow:0 15px 35px rgba(0,0,0,0.12);
        }

        .card h3{
            color:#777;
            margin-bottom:12px;
            font-size:15px;
            font-weight:600;
            word-wrap:break-word;
            overflow-wrap:break-word;
            flex-shrink:0;
        }

        .card p{
            font-size:36px;
            font-weight:700;
            color:#5c2d2b;
            margin:12px 0;
            line-height:1.2;
            word-wrap:break-word;
            overflow-wrap:break-word;
            flex-shrink:0;
        }

        .card small{
            display:block;
            margin-top:auto;
            color:#555;
            font-size:14px;
            line-height:1.5;
            word-wrap:break-word;
            overflow-wrap:break-word;
            flex-shrink:0;
        }

        .card-progress{
            cursor:pointer;
            transition:all 0.3s ease;
        }

        .card-progress-bars{
            display:flex;
            flex-direction:column;
            gap:14px;
            margin:16px 0;
        }

        .progress-item{
            display:flex;
            flex-direction:column;
            gap:6px;
        }

        .progress-label{
            font-size:12px;
            font-weight:600;
            color:#555;
        }

        .progress-bar{
            width:100%;
            background:#e5e5e5;
            height:18px;
            border-radius:18px;
            overflow:hidden;
        }

        .progress{
            height:100%;
            background:linear-gradient(90deg, #5c2d2b, #b5655f);
            color:white;
            font-size:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:600;
        }

        .section{
            background:white;
            border-radius:22px;
            padding:25px;
            margin-bottom:25px;
            box-shadow:0 10px 25px rgba(0,0,0,0.06);
        }

        .section h2{
            margin-bottom:20px;
            color:#5c2d2b;
        }

        .notifications{
            list-style:none;
        }

        .notifications li{
            padding:18px;
            border-radius:14px;
            background:#faf7f7;
            margin-bottom:15px;
            border-left:5px solid #5c2d2b;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#fafafa;
            color:#555;
        }

        table th,
        table td{
            padding:16px;
            border-bottom:1px solid #eee;
            text-align:left;
        }

        table tr:hover{
            background:#fafafa;
        }

        .status{
            padding:8px 14px;
            border-radius:30px;
            font-size:12px;
            font-weight:700;
        }

        .pending{
            background:#ffe7c2;
            color:#9b5a00;
        }

        .approved{
            background:#d8f5dc;
            color:#1f7a34;
        }

        .review{
            background:#dcecff;
            color:#1451a6;
        }

        .progress-container{
            margin-bottom:22px;
        }

        .progress-label{
            margin-bottom:10px;
            font-weight:600;
        }

        .progress-bar{
            width:100%;
            background:#e5e5e5;
            height:22px;
            border-radius:20px;
            overflow:hidden;
        }

        .progress{
            height:100%;
            background:linear-gradient(90deg, #5c2d2b, #b5655f);
            color:white;
            font-size:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:600;
        }

        .ai-box{
            background:#faf7f7;
            border-left:5px solid #5c2d2b;
            padding:22px;
            border-radius:16px;
            line-height:1.8;
        }

        .content-section{
            display:none;
        }

        .content-section.active{
            display:block;
        }

        .settings-box{
            line-height:2;
        }

        @media(max-width:900px){
            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .main{
                margin-left:0;
            }
        }
    </style>
</head>
<body>
    @php
        $role = $role ?? (auth()->check() ? auth()->user()->role : 'guest');
    @endphp

   <x-sidebar :role="$role"/>

    <div class="main">
        <div class="topbar">
            <h1>Integrated Performance Management System</h1>
            <p>Welcome back, {{ ucfirst($role) }}.</p>
        </div>

        @yield('content')
    </div>

    <script>
        const menuLinks = document.querySelectorAll(".menu-link");
        const sections = document.querySelectorAll(".content-section");

        menuLinks.forEach(link => {
            link.addEventListener("click", function(e) {
                e.preventDefault();

                menuLinks.forEach(item => item.classList.remove("active"));
                this.classList.add("active");

                const target = this.getAttribute("data-target");
                sections.forEach(section => section.classList.remove("active"));

                        const element = document.getElementById(target);
                if (element) {
                    element.classList.add("active");
                }
            });
        });

        const logoutLink = document.getElementById('logout-link');
        const logoutForm = document.getElementById('logout-form');

        if (logoutLink && logoutForm) {
            logoutLink.addEventListener('click', function(event) {
                event.preventDefault();
                logoutForm.submit();
            });
        }

        // Notification Bell Functions
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('active');
        }

        function navigateToSection(sectionId) {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.remove('active');
            
            sections.forEach(section => section.classList.remove('active'));
            const element = document.getElementById(sectionId);
            if (element) {
                element.classList.add('active');
            }
            
            menuLinks.forEach(link => {
                if (link.getAttribute('data-target') === sectionId) {
                    menuLinks.forEach(item => item.classList.remove('active'));
                    link.classList.add('active');
                }
            });
        }

        // Close notification dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const notificationBell = document.getElementById('notificationBell');
            const notificationDropdown = document.getElementById('notificationDropdown');
            
            if (!notificationBell.contains(event.target) && !notificationDropdown.contains(event.target)) {
                notificationDropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>
