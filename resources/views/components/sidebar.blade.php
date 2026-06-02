<div class="sidebar">
    <div class="sidebar-header">
        <h2>IPMS</h2>
        <div style="position:relative;">
            @php 
                $unread = auth()->check() ? auth()->user()->unreadNotifications : collect(); 
            @endphp
            
            <button class="notification-bell" id="notificationBell" onclick="toggleNotifications()">
                🔔
                @if($unread->count() > 0)
                    <span class="notification-badge" id="notificationCount">{{ $unread->count() }}</span>
                @endif
            </button>
            
            <div class="notification-dropdown" id="notificationDropdown">
                <div class="notification-dropdown-header">
                    Notifications 
                </div>
                
                @forelse($unread as $notification)
                    <div class="notification-item">
                        <div class="notification-item-title">{{ $notification->data['title'] ?? 'Notice' }}</div>
                        <div class="notification-item-text">{{ $notification->data['message'] ?? '' }}</div>
                        <div class="notification-item-time">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="notification-item">
                        <div class="notification-item-text">You have no new notifications.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <p>University of Antique - Main Campus</p>
    <ul>
        @switch($role)
            @case('admin')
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
                @break

            @case('dean')
                <li>
                    <a href="{{ route('dean.dashboard') }}" 
                       class="menu-link {{ request()->routeIs('dean.dashboard') ? 'active' : '' }}">
                        My Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('dean.ipcr.index') }}" 
                       class="menu-link {{ request()->routeIs('dean.ipcr.*') ? 'active' : '' }}">
                        Dean Reviews
                    </a>
                </li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Approvals</a></li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Reports</a></li>
                @break

            @case('evaluator')
                <li><a href="#" class="menu-link" data-target="reviews">Employee Reviews</a></li>
                <li><a href="#" class="menu-link" data-target="approvals">Approvals</a></li>
                <li><a href="#" class="menu-link" data-target="monitoring">Monitoring</a></li>
                <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                @break

            @case('head')
                <li>
                    <a href="{{ route('head.dashboard') }}" 
                       class="menu-link {{ request()->routeIs('head.dashboard') ? 'active' : '' }}">
                        My Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('head.ipcr.index') }}" 
                       class="menu-link {{ request()->routeIs('head.ipcr.*') ? 'active' : '' }}">
                        Review IPCR Submissions
                    </a>
                </li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Department Objectives</a></li>
                <li><a href="#" class="menu-link" onclick="alert('Module pending Phase 2 development.');">Analytics & Reports</a></li>
                @break

            @case('hr')
                <li><a href="#" class="menu-link" data-target="employees">Employee Records</a></li>
                <li><a href="#" class="menu-link" data-target="recruitment">Recruitment</a></li>
                <li><a href="#" class="menu-link" data-target="payroll">Payroll</a></li>
                <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                @break

            @case('staff')
                <li><a href="#" class="menu-link" data-target="profile">My Profile</a></li>
                <li><a href="#" class="menu-link" data-target="tasks">Tasks</a></li>
                <li><a href="#" class="menu-link" data-target="accomplishments">Accomplishments</a></li>
                <li><a href="#" class="menu-link" data-target="results">Evaluation Results</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                @break

            @case('vp')
                <li><a href="#" class="menu-link" data-target="summary">Executive Summary</a></li>
                <li><a href="#" class="menu-link" data-target="college-performance">College Performance</a></li>
                <li><a href="#" class="menu-link" data-target="approvals">Approvals</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                @break

            @case('president')
                <li><a href="#" class="menu-link" data-target="institutional-kpis">Institutional KPIs</a></li>
                <li><a href="#" class="menu-link" data-target="governance">Governance</a></li>
                <li><a href="#" class="menu-link" data-target="announcements">Announcements</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                @break

            @case('faculty')
                <li>
                    <a href="{{ route('faculty.dashboard') }}" 
                       class="menu-link {{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}">
                        My Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('faculty.ipcr.index') }}" 
                       class="menu-link {{ request()->routeIs('faculty.ipcr.*') ? 'active' : '' }}">
                        Objectives & IPCR
                    </a>
                </li>
                @break

            @case('it')
                <li><a href="#" class="menu-link" data-target="support">IT Support</a></li>
                <li><a href="#" class="menu-link" data-target="logs">System Logs</a></li>
                <li><a href="#" class="menu-link" data-target="backup">Backup</a></li>
                <li><a href="#" class="menu-link" data-target="maintenance">Maintenance</a></li>
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                @break

            @default
                <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
        @endswitch

        <li>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </li>
    </ul>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</div>