@extends('admin.layout.app')

@section('title', 'Admin Dashboard')

@section('content')
<style>
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }
        .stat-card.employees i { color: #667eea; }
        .stat-card.requests i { color: #e53e3e; }
        .stat-card.attendance i { color: #38a169; }
        .stat-card.payroll i { color: #d69e2e; }
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        .quick-action-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            height: 100%;
            transition: transform 0.3s;
        }
        .quick-action-card:hover {
            transform: translateY(-3px);
        }
        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        .bg-primary-light { background-color: rgba(102, 126, 234, 0.1); color: #667eea; }
        .bg-success-light { background-color: rgba(56, 161, 105, 0.1); color: #38a169; }
        .bg-warning-light { background-color: rgba(214, 158, 46, 0.1); color: #d69e2e; }
        .bg-info-light { background-color: rgba(0, 180, 216, 0.1); color: #00b4d8; }
        .bg-purple-light { background-color: rgba(118, 75, 162, 0.1); color: #764ba2; }
        .bg-orange-light { background-color: rgba(251, 146, 60, 0.1); color: #fb923c; }
        .recent-activity {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
        }
        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1rem;
        }
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
    </style>

<!-- Welcome Card -->
<div class="welcome-card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <div>
            <h1>Welcome, {{ Auth::user()->name }}! 👋</h1>
            <p style="margin:0;">Here's your admin dashboard for managing the employee portal system.</p>
        </div>
        <div style="text-align:right;">
            <div style="background:white;color:#2d3748;border-radius:8px;padding:15px;display:inline-block;">
                <h4 style="margin:0;" id="current-time">{{ now()->format('h:i:s A') }}</h4>
                <small style="color:#718096;">{{ now()->format('l, F d, Y') }}</small>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

                <!-- Statistics Cards -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:30px;">
                    <div class="stat-card employees">
                        <i class="fas fa-users"></i>
                        <h3 style="color:#667eea;">{{ $totalEmployees ?? 0 }}</h3>
                        <p style="color:#718096;margin:0;">Total Employees</p>
                    </div>
                    <div class="stat-card requests">
                        <i class="fas fa-edit"></i>
                        <h3 style="color:#e53e3e;">{{ $pendingCorrections ?? 0 }}</h3>
                        <p style="color:#718096;margin:0;">Pending Corrections</p>
                    </div>
                    <div class="stat-card attendance">
                        <i class="fas fa-user-check"></i>
                        <h3 style="color:#38a169;">{{ $todayPresent ?? 0 }}/{{ $totalEmployees ?? 0 }}</h3>
                        <p style="color:#718096;margin:0;">Today's Attendance</p>
                    </div>
                    <div class="stat-card payroll">
                        <i class="fas fa-money-bill-wave"></i>
                        <h3 style="color:#d69e2e;">{{ $pendingPayroll ?? 0 }}</h3>
                        <p style="color:#718096;margin:0;">Pending Payroll</p>
                    </div>
                </div>

<!-- Quick Actions -->
<div class="card">
    <h5><i class="fas fa-bolt" style="color:#ffc107;"></i> Quick Actions</h5>
    
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">
        <a href="{{ route('admin.employees.index') }}" class="quick-action-card" style="text-decoration:none;color:inherit;">
            <div style="text-align:center;">
                <div class="action-icon bg-primary-light" style="margin:0 auto;">
                    <i class="fas fa-users"></i>
                </div>
                <h6 style="margin:0;">Manage Employees</h6>
            </div>
        </a>
        <a href="{{ route('admin.timekeeping.index') }}" class="quick-action-card" style="text-decoration:none;color:inherit;">
            <div style="text-align:center;">
                <div class="action-icon bg-success-light" style="margin:0 auto;">
                    <i class="fas fa-clock"></i>
                </div>
                <h6 style="margin:0;">Timekeeping</h6>
            </div>
        </a>
        <a href="{{ route('admin.corrections.index') }}" class="quick-action-card" style="text-decoration:none;color:inherit;">
            <div style="text-align:center;">
                <div class="action-icon bg-warning-light" style="margin:0 auto;">
                    <i class="fas fa-edit"></i>
                </div>
                <h6 style="margin:0;">Corrections</h6>
            </div>
        </a>
        <a href="{{ route('admin.leaves.index') }}" class="quick-action-card" style="text-decoration:none;color:inherit;">
            <div style="text-align:center;">
                <div class="action-icon bg-info-light" style="margin:0 auto;">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h6 style="margin:0;">Leave Management</h6>
            </div>
        </a>
        <a href="{{ route('admin.payroll.index') }}" class="quick-action-card" style="text-decoration:none;color:inherit;">
            <div style="text-align:center;">
                <div class="action-icon bg-purple-light" style="margin:0 auto;">
                    <i class="fas fa-money-bill"></i>
                </div>
                <h6 style="margin:0;">Payroll</h6>
            </div>
        </a>
        <a href="{{ route('admin.holidays.index') }}" class="quick-action-card" style="text-decoration:none;color:inherit;">
            <div style="text-align:center;">
                <div class="action-icon bg-orange-light" style="margin:0 auto;">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h6 style="margin:0;">Holidays</h6>
            </div>
        </a>
    </div>
</div>

<!-- Recent Activity & Charts -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px;">
    <div class="recent-activity">
        <h5><i class="fas fa-list-alt" style="color:#667eea;"></i> Recent Activity</h5>
        <div>
            @forelse($recentActivities ?? [] as $activity)
            <div class="activity-item">
                <div class="activity-icon {{ $activity['color'] ?? 'bg-primary-light' }}">
                    <i class="{{ $activity['icon'] ?? 'fas fa-info' }}"></i>
                </div>
                <div style="flex:1;">
                    <h6 style="margin:0 0 5px 0;">{{ $activity['title'] ?? 'Activity' }}</h6>
                    <p style="margin:0 0 5px 0;color:#718096;">{{ $activity['description'] ?? 'No description' }}</p>
                    <small style="color:#718096;">{{ $activity['time']->diffForHumans() ?? 'Unknown time' }}</small>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:40px;color:#718096;">
                <i class="fas fa-inbox" style="font-size:32px;margin-bottom:10px;"></i>
                <p>No recent activities</p>
            </div>
            @endforelse
        </div>
    </div>
    
    <div class="chart-container">
        <h5><i class="fas fa-chart-bar" style="color:#28a745;"></i> Weekly Attendance Overview</h5>
        <div style="padding:15px 0;">
            @foreach($weeklyAttendance ?? [] as $day)
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <div>
                    <strong>{{ $day['day'] ?? 'Day' }}</strong>
                    <small style="color:#718096;display:block;">{{ $day['date'] ?? 'Date' }}</small>
                </div>
                <div style="text-align:right;">
                    <div style="width:150px;height:8px;background:#e2e8f0;border-radius:4px;overflow:hidden;display:inline-block;">
                        <div style="width:{{ $day['rate'] ?? 0 }}%;height:100%;background:#28a745;"></div>
                    </div>
                    <small style="color:#718096;">{{ $day['present'] ?? 0 }}/{{ $day['total'] ?? 0 }} ({{ $day['rate'] ?? 0 }}%)</small>
                </div>
            </div>
            @endforeach
            
            @php
                $avgRate = collect($weeklyAttendance ?? [])->avg('rate') ?? 0;
            @endphp
            
            <div style="margin-top:15px;padding-top:15px;border-top:1px solid #e2e8f0;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-weight:600;">Weekly Average</span>
                    <div style="width:150px;height:10px;background:#e2e8f0;border-radius:5px;overflow:hidden;display:inline-block;">
                        <div style="width:{{ $avgRate }}%;height:100%;background:#667eea;"></div>
                    </div>
                    <span style="font-weight:600;">{{ round($avgRate, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update current time every second
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour12: true, 
        hour: 'numeric', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    const timeElement = document.getElementById('current-time');
    if (timeElement) {
        timeElement.textContent = timeString;
    }
}
setInterval(updateTime, 1000);
updateTime();
</script>

@endsection