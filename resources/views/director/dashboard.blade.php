@extends('layouts.dashboard')

@section('title', 'Director Dashboard')

@section('content')
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            opacity: 0.9;
            text-transform: uppercase;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-card.total { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.pending { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.approved { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.rejected { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .stat-card.average { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        
        .section-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .overview-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .overview-table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        
        .overview-table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-approved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .action-btn {
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #333;
        }
        
        .action-btn:hover {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateY(-2px);
        }
        
        .dashboard-top {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .dashboard-top h1 {
            margin: 0 0 10px 0;
            font-size: 32px;
        }
        
        .dashboard-top p {
            margin: 0;
            opacity: 0.9;
            font-size: 16px;
        }
        
        .alert-box {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
            padding: 15px;
            margin-top: 15px;
            border-radius: 4px;
            color: #155724;
        }
    </style>

    <section id="dashboard" class="section content-section active">
        <div class="dashboard-top">
            <h1>Director Dashboard</h1>
            <p>Monitor institutional performance metrics, oversee IPCR approvals, and track college-wide evaluation progress.</p>
            @if(isset($pendingIpcr) && $pendingIpcr > 0)
                <div class="alert-box">
                    <strong>{{ $pendingIpcr }} IPCR submission(s)</strong> pending review and approval across departments.
                </div>
            @endif
        </div>

        <div class="dashboard-grid">
            <div class="stat-card total">
                <h3>Total IPCR Forms</h3>
                <div class="number">{{ $totalIpcr ?? 0 }}</div>
                <p style="margin: 0; font-size: 12px;">Institution-wide submissions</p>
            </div>
            <div class="stat-card pending">
                <h3>Pending Review</h3>
                <div class="number">{{ $pendingIpcr ?? 0 }}</div>
                <p style="margin: 0; font-size: 12px;">Awaiting approval</p>
            </div>
            <div class="stat-card approved">
                <h3>Approved Forms</h3>
                <div class="number">{{ $approvedIpcr ?? 0 }}</div>
                <p style="margin: 0; font-size: 12px;">Successfully completed</p>
            </div>
            <div class="stat-card rejected">
                <h3>Rejected Forms</h3>
                <div class="number">{{ $rejectedIpcr ?? 0 }}</div>
                <p style="margin: 0; font-size: 12px;">Requiring resubmission</p>
            </div>
            <div class="stat-card average">
                <h3>Average Rating</h3>
                <div class="number">{{ isset($averageRating) ? number_format($averageRating, 2) : 'N/A' }}</div>
                <p style="margin: 0; font-size: 12px;">Overall performance</p>
            </div>
        </div>
    </section>

    <section id="quick-actions" class="section">
        <h2 class="section-title">Quick Actions</h2>
        <div class="quick-actions">
            <a href="#" class="action-btn">
                <h4 style="margin: 0 0 5px 0;">View All IPCR Forms</h4>
                <p style="margin: 0; font-size: 12px; opacity: 0.8;">Access complete submission records</p>
            </a>
            <a href="#" class="action-btn">
                <h4 style="margin: 0 0 5px 0;">Generate Reports</h4>
                <p style="margin: 0; font-size: 12px; opacity: 0.8;">Create performance analytics</p>
            </a>
            <a href="#" class="action-btn">
                <h4 style="margin: 0 0 5px 0;">Review Pending Approvals</h4>
                <p style="margin: 0; font-size: 12px; opacity: 0.8;">Manage submissions in queue</p>
            </a>
            <a href="#" class="action-btn">
                <h4 style="margin: 0 0 5px 0;">Department Analytics</h4>
                <p style="margin: 0; font-size: 12px; opacity: 0.8;">View department-level metrics</p>
            </a>
        </div>
    </section>

    <section id="summary" class="section">
        <h2 class="section-title">Performance Overview</h2>
        <table class="overview-table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                    <th>Percentage</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="status-badge status-approved">Approved</span></td>
                    <td><strong>{{ $approvedIpcr ?? 0 }}</strong></td>
                    <td>
                        @if($totalIpcr > 0)
                            {{ number_format(($approvedIpcr / $totalIpcr) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </td>
                    <td><a href="#" style="color: #667eea; text-decoration: none;">View Details →</a></td>
                </tr>
                <tr>
                    <td><span class="status-badge status-pending">Pending</span></td>
                    <td><strong>{{ $pendingIpcr ?? 0 }}</strong></td>
                    <td>
                        @if($totalIpcr > 0)
                            {{ number_format(($pendingIpcr / $totalIpcr) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </td>
                    <td><a href="#" style="color: #667eea; text-decoration: none;">Review →</a></td>
                </tr>
                <tr>
                    <td><span class="status-badge status-rejected">Rejected</span></td>
                    <td><strong>{{ $rejectedIpcr ?? 0 }}</strong></td>
                    <td>
                        @if($totalIpcr > 0)
                            {{ number_format(($rejectedIpcr / $totalIpcr) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </td>
                    <td><a href="#" style="color: #667eea; text-decoration: none;">Manage →</a></td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="alerts" class="section">
        <h2 class="section-title">System Alerts & Reminders</h2>
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107;">
            <p style="margin: 0; color: #333;">
                <strong>📌 Note:</strong> Directors can oversee institution-wide IPCR submissions, track approval statuses across departments, and generate comprehensive performance reports. Use the quick actions above to access detailed information.
            </p>
        </div>
    </section>
@endsection
