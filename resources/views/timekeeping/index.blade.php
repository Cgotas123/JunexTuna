@extends('Layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-clock"></i> Timekeeping
    </h1>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-user-check"></i>
            <h3>CLOCKED IN TODAY</h3>
            <div class="number">{{ $stats['clocked_in_today'] }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-user-clock"></i>
            <h3>PENDING REQUESTS</h3>
            <div class="number">{{ $stats['pending_requests'] }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-calendar-day"></i>
            <h3>THIS WEEK</h3>
            <div class="number">{{ $stats['this_week'] }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-exclamation-triangle"></i>
            <h3>ABSENCES</h3>
            <div class="number">{{ $stats['absences'] }}</div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h3 style="color: #2d3748; margin: 0;">Timekeeping Actions</h3>
            <div style="display: flex; gap: 10px;">
                <form action="{{ route('attendance.clockIn') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-sign-in-alt"></i> Clock In
                    </button>
                </form>
                <form action="{{ route('attendance.clockOut') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sign-out-alt"></i> Clock Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Today's Attendance -->
    <div class="card">
        <h3 style="color: #2d3748; margin-bottom: 20px;">Today's Attendance - {{ \Carbon\Carbon::today()->format('F d, Y') }}</h3>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Total Hours</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</td>
                        <td>{{ $attendance->employee->department ?? 'N/A' }}</td>
                        <td>
                            @if($attendance->clock_in)
                                {{ \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') }}
                                @if($attendance->late_minutes > 0)
                                    <span style="color: #e53e3e; font-size: 12px;">(Late {{ $attendance->late_minutes }}m)</span>
                                @endif
                            @else
                                <span style="color: #a0aec0;">Not clocked in</span>
                            @endif
                        </td>
                        <td>
                            @if($attendance->clock_out)
                                {{ \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') }}
                            @else
                                <span style="color: #a0aec0;">Not clocked out</span>
                            @endif
                        </td>
                        <td>
                            @if($attendance->total_hours > 0)
                                {{ number_format($attendance->total_hours, 2) }} hrs
                            @else
                                <span style="color: #a0aec0;">-</span>
                            @endif
                        </td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; 
                                background: {{ $attendance->status == 'present' ? '#48bb78' : ($attendance->status == 'absent' ? '#f56565' : ($attendance->status == 'late' ? '#ed8936' : '#a0aec0')) }};
                                color: white; font-size: 12px;">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #718096;">
                            <i class="fas fa-clock fa-3x" style="margin-bottom: 20px; opacity: 0.5;"></i>
                            <br>
                            No attendance records for today.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid">
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 15px;">
                <i class="fas fa-stopwatch"></i> Attendance Corrections
            </h3>
            <p>Request corrections for your attendance records.</p>
            <a href="{{ route('attendance.corrections') }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Manage Corrections
            </a>
        </div>

        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 15px;">
                <i class="fas fa-chart-bar"></i> Reports
            </h3>
            <p>Generate attendance reports and analytics.</p>
            <button class="btn btn-secondary" disabled>
                <i class="fas fa-download"></i> Generate Report
            </button>
        </div>
    </div>
</div>

<style>
    .table-responsive {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        padding: 15px;
        text-align: left;
    }
    table td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    table tr:hover {
        background-color: #f7fafc;
    }
    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-success { background: #48bb78; color: white; }
    .btn-warning { background: #ed8936; color: white; }
    .btn-info { background: #4299e1; color: white; }
    .btn-secondary { background: #a0aec0; color: white; }
</style>
@endsection