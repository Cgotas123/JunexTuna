<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7fafc;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h1 {
            color: #2d3748;
            margin-bottom: 10px;
        }
        .welcome {
            color: #718096;
            font-size: 14px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-card .label {
            color: #718096;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .stat-card .value {
            color: #2d3748;
            font-size: 28px;
            font-weight: bold;
        }
        .clock-section {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        .current-time {
            font-size: 48px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 10px;
        }
        .current-date {
            color: #718096;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .clock-status {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .clock-status.clocked-in {
            background: #c6f6d5;
            color: #22543d;
        }
        .clock-status.clocked-out {
            background: #fed7d7;
            color: #742a2a;
        }
        .clock-status.not-clocked {
            background: #e2e8f0;
            color: #4a5568;
        }
        .clock-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #4299e1;
            color: white;
        }
        .btn-primary:hover {
            background: #3182ce;
        }
        .btn-success {
            background: #48bb78;
            color: white;
        }
        .btn-success:hover {
            background: #38a169;
        }
        .btn-secondary {
            background: #cbd5e0;
            color: #2d3748;
        }
        .btn-secondary:hover {
            background: #a0aec0;
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .quick-link {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-decoration: none;
            color: #2d3748;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .quick-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .quick-link .icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .quick-link .title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .quick-link .desc {
            font-size: 14px;
            color: #718096;
        }
        .recent-attendance {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background: #f7fafc;
            font-weight: 600;
            color: #2d3748;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success {
            background: #c6f6d5;
            color: #22543d;
        }
        .badge-danger {
            background: #fed7d7;
            color: #742a2a;
        }
        .badge-warning {
            background: #feebc8;
            color: #7c2d12;
        }
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>My Attendance</h1>
            <p class="welcome">Welcome back, {{ $employee->first_name }} {{ $employee->last_name }}!</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Present Days</div>
                <div class="value">{{ $stats['present_days'] }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Absent Days</div>
                <div class="value">{{ $stats['absent_days'] }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Late Days</div>
                <div class="value">{{ $stats['late_days'] }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Hours</div>
                <div class="value">{{ number_format($stats['total_hours'], 1) }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Late Minutes</div>
                <div class="value">{{ $stats['total_late_minutes'] }}</div>
            </div>
        </div>

        <div class="clock-section">
            <div class="current-time" id="currentTime">00:00:00</div>
            <div class="current-date" id="currentDate"></div>
            
            @if($todayAttendance)
                @if($todayAttendance->clock_in && !$todayAttendance->clock_out)
                    <div class="clock-status clocked-in">
                        ✓ Clocked In at {{ $todayAttendance->clock_in->format('h:i A') }}
                    </div>
                    <form action="{{ route('employee.attendance.clock-out') }}" method="POST">
                        @csrf
                        <div class="clock-buttons">
                            <button type="submit" class="btn btn-primary">Clock Out</button>
                        </div>
                    </form>
                @elseif($todayAttendance->clock_in && $todayAttendance->clock_out)
                    <div class="clock-status clocked-out">
                        ✓ Completed for Today
                    </div>
                    <p style="color: #718096; margin-top: 10px;">
                        Clocked In: {{ $todayAttendance->clock_in->format('h:i A') }} | 
                        Clocked Out: {{ $todayAttendance->clock_out->format('h:i A') }} | 
                        Hours: {{ number_format($todayAttendance->total_hours, 2) }}
                    </p>
                @endif
            @else
                <div class="clock-status not-clocked">Not Clocked In</div>
                <form action="{{ route('employee.attendance.clock-in') }}" method="POST">
                    @csrf
                    <div class="clock-buttons">
                        <button type="submit" class="btn btn-success">Clock In</button>
                    </div>
                </form>
            @endif
        </div>

        <div class="quick-links">
            <a href="{{ route('employee.attendance.history') }}" class="quick-link">
                <div class="icon">📊</div>
                <div class="title">Attendance History</div>
                <div class="desc">View your complete attendance records</div>
            </a>
            <a href="{{ route('employee.corrections.index') }}" class="quick-link">
                <div class="icon">✏️</div>
                <div class="title">Correction Requests</div>
                <div class="desc">Request attendance corrections</div>
            </a>
            <a href="{{ route('dashboard') }}" class="quick-link">
                <div class="icon">🏠</div>
                <div class="title">Dashboard</div>
                <div class="desc">Back to main dashboard</div>
            </a>
        </div>

        <div class="recent-attendance">
            <h2 style="margin-bottom: 20px;">This Month's Attendance</h2>
            @if($monthlyAttendances->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Total Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlyAttendances as $attendance)
                            <tr>
                                <td>{{ $attendance->date->format('M d, Y') }}</td>
                                <td>{{ $attendance->clock_in ? $attendance->clock_in->format('h:i A') : '-' }}</td>
                                <td>{{ $attendance->clock_out ? $attendance->clock_out->format('h:i A') : '-' }}</td>
                                <td>{{ number_format($attendance->total_hours, 2) }}</td>
                                <td>
                                    @if($attendance->status == 'present')
                                        <span class="badge badge-success">Present</span>
                                    @elseif($attendance->status == 'absent')
                                        <span class="badge badge-danger">Absent</span>
                                    @elseif($attendance->status == 'late')
                                        <span class="badge badge-warning">Late ({{ $attendance->late_minutes }} min)</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="text-align: center; color: #718096; padding: 40px;">No attendance records for this month.</p>
            @endif
        </div>
    </div>

    <script>
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour12: false, 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            });
            const dateString = now.toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            document.getElementById('currentTime').textContent = timeString;
            document.getElementById('currentDate').textContent = dateString;
        }
        
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>