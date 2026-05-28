{{-- <div class="sidebar">

    <h2>IPMS</h2>

    <p>University of Antique - Main Campus</p>

    <ul>

        <li>
            <a href="#" class="menu-link active" data-target="dashboard">
                Dashboard
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="objective">
                Objective Setting
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="progress">
                Progress Monitoring
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="approval">
                Approval Workflow
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="evaluation">
                Performance Evaluations
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="tracking">
                Document Tracking
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="records">
                Performance Records
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="analytics">
                Analytics & Reports
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="ai">
                AI Insights
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="notifications">
                Notifications
            </a>
        </li>

        <li>
            <a href="#" class="menu-link" data-target="settings">
                Settings
            </a>
        </li>

        <li>
            <a href="{{ route('login') }}">
                Logout
            </a>
        </li>

    </ul>

</div> --}}

 <div class="sidebar">
        <div class="sidebar-header">
            <h2>IPMS</h2>
            <div style="position:relative;">
                <button class="notification-bell" id="notificationBell" onclick="toggleNotifications()">
                    🔔
                    <span class="notification-badge" id="notificationCount">3</span>
                </button>
                
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-dropdown-header">Notifications</div>
                    <div class="notification-item" onclick="navigateToSection('notifications')">
                        <div class="notification-item-title">IPCR Submission Reminder</div>
                        <div class="notification-item-text">Your IPCR draft is due in 3 days</div>
                        <div class="notification-item-time">2 hours ago</div>
                    </div>
                    <div class="notification-item" onclick="navigateToSection('results')">
                        <div class="notification-item-title">Supervisor Feedback</div>
                        <div class="notification-item-text">New feedback received for accomplishment submission</div>
                        <div class="notification-item-time">5 hours ago</div>
                    </div>
                    <div class="notification-item" onclick="navigateToSection('objectives')">
                        <div class="notification-item-title">Approval Update</div>
                        <div class="notification-item-text">Your research objective has been approved</div>
                        <div class="notification-item-time">1 day ago</div>
                    </div>
                </div>
            </div>
        </div>
        <p>University of Antique - Main Campus</p>
        <ul>
            <li><a href="#" class="menu-link active" data-target="dashboard">Dashboard</a></li>

            @switch($role)
                @case('admin')
                    <li><a href="#" class="menu-link" data-target="users">Users</a></li>
                    <li><a href="#" class="menu-link" data-target="departments">Departments</a></li>
                    <li><a href="#" class="menu-link" data-target="kpis">KPIs</a></li>
                    <li><a href="#" class="menu-link" data-target="evaluations">Evaluations</a></li>
                    <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                    <li><a href="#" class="menu-link" data-target="analytics">Analytics</a></li>
                    <li><a href="#" class="menu-link" data-target="tracking">Document Tracking</a></li>
                    <li><a href="#"notifications-section" " class="menu-link" data-target="notifications">Notifications</a></li>
                    <li><a href="#" class="menu-link" data-target="audit">Audit Logs</a></li>
                    <li><a href="#" class="menu-link" data-target="settings">Settings</a></li>
                    @break

                @case('dean')
                    <li><a href="#" class="menu-link" data-target="reviews">Dean Reviews</a></li>
                    <li><a href="#" class="menu-link" data-target="approvals">Approvals</a></li>
                    <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                    <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                    @break

                @case('evaluator')
                    <li><a href="#" class="menu-link" data-target="reviews">Employee Reviews</a></li>
                    <li><a href="#" class="menu-link" data-target="approvals">Approvals</a></li>
                    <li><a href="#" class="menu-link" data-target="monitoring">Monitoring</a></li>
                    <li><a href="#" class="menu-link" data-target="reports">Reports</a></li>
                    <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                    @break

                @case('head')
                    <li><a href="#" class="menu-link" data-target="office-objectives">Department Objectives</a></li>
                    <li><a href="#" class="menu-link" data-target="office-evaluations">Department Evaluations</a></li>
                    <li><a href="#" class="menu-link" data-target="analytics">Analytics</a></li>
                    <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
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
                    <li><a href="#" class="menu-link" data-target="profile">My Profile</a></li>
                    <li><a href="#" class="menu-link" data-target="objectives">Objectives</a></li>
                    <li><a href="#" class="menu-link" data-target="accomplishments">Accomplishments</a></li>
                    <li><a href="#" class="menu-link" data-target="progress">Progress</a></li>
                    <li><a href="#" class="menu-link" data-target="results">Evaluation Results</a></li>
                    <li><a href="#" class="menu-link" data-target="ai">AI Insights</a></li>
                    <li><a href="#" class="menu-link" data-target="notifications">Notifications</a></li>
                    <li><a href="#" class="menu-link" data-target="history">History</a></li>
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

            <li><a href="#" id="logout-link">Logout</a></li>
        </ul>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>