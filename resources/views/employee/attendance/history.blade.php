@extends('admin.layout.app')

@section('title', 'Attendance History')

@section('content')

<style>
/* Hide large pagination arrows */
.pagination .page-link {
    font-size: 14px !important;
}
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    font-size: 12px !important;
}
/* Override any large arrow styles */
.pagination svg {
    width: 16px !important;
    height: 16px !important;
}
</style>

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-history"></i> Attendance History
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
</div>
@endif

<!-- Filter Options -->
<div class="card">
    <h5><i class="fas fa-filter"></i> Filter Attendance Records</h5>
    <form method="GET" action="{{ route('employee.attendance.history') }}">
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
            <div>
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div>
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('employee.attendance.history') }}" class="btn btn-secondary">
                    <i class="fas fa-refresh"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Attendance Records -->
<div class="card">
    <h5><i class="fas fa-table"></i> Attendance Records</h5>
    
    @if($attendances->count() > 0)
    <div style="overflow-x: auto;">
        <table class="table table-striped">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th><i class="fas fa-calendar"></i> Date</th>
                    <th><i class="fas fa-calendar-day"></i> Day</th>
                    <th><i class="fas fa-sign-in-alt"></i> Clock In</th>
                    <th><i class="fas fa-sign-out-alt"></i> Clock Out</th>
                    <th><i class="fas fa-clock"></i> Hours Worked</th>
                    <th><i class="fas fa-info-circle"></i> Status</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $attendance)
                <tr>
                    <td style="font-weight: 600;">{{ $attendance->date->format('M d, Y') }}</td>
                    <td>{{ $attendance->date->format('l') }}</td>
                    <td>
                        @if($attendance->clock_in)
                            <span style="color: #28a745; font-weight: 600;">
                                {{ \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') }}
                            </span>
                        @else
                            <span style="color: #dc3545;">-</span>
                        @endif
                    </td>
                    <td>
                        @if($attendance->clock_out)
                            <span style="color: #dc3545; font-weight: 600;">
                                {{ \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') }}
                            </span>
                        @else
                            <span style="color: #ffc107;">-</span>
                        @endif
                    </td>
                    <td>
                        @if($attendance->clock_in && $attendance->clock_out)
                            @php
                                $clockIn = \Carbon\Carbon::parse($attendance->clock_in);
                                $clockOut = \Carbon\Carbon::parse($attendance->clock_out);
                                $hoursWorked = $clockOut->diffInHours($clockIn);
                                $minutesWorked = $clockOut->diffInMinutes($clockIn) % 60;
                            @endphp
                            <span style="color: #667eea; font-weight: 600;">
                                {{ $hoursWorked }}h {{ $minutesWorked }}m
                            </span>
                        @else
                            <span style="color: #6c757d;">0.00</span>
                        @endif
                    </td>
                    <td>
                        @if($attendance->status == 'present')
                            <span class="badge badge-success">Present</span>
                        @elseif($attendance->status == 'absent')
                            <span class="badge badge-danger">Absent</span>
                        @elseif($attendance->status == 'late')
                            <span class="badge badge-warning">Late</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($attendance->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($attendance->status != 'absent')
                            <a href="{{ route('employee.corrections.create') }}?attendance_id={{ $attendance->id }}" 
                               class="btn btn-info btn-sm" title="Request Correction">
                                <i class="fas fa-edit"></i>
                            </a>
                        @else
                            <span style="color: #6c757d;">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($attendances->hasPages())
    <div style="margin-top: 20px; text-align: center;">
        <div style="display: inline-flex; gap: 5px; align-items: center;">
            @if($attendances->onFirstPage())
                <span style="padding: 8px 12px; color: #6c757d; background: #f8f9fa; border-radius: 4px;">Previous</span>
            @else
                <a href="{{ $attendances->appends(request()->query())->previousPageUrl() }}" 
                   style="padding: 8px 12px; color: #007bff; background: white; border: 1px solid #dee2e6; border-radius: 4px; text-decoration: none;">
                   Previous
                </a>
            @endif

            <span style="margin: 0 10px; color: #6c757d;">
                Page {{ $attendances->currentPage() }} of {{ $attendances->lastPage() }}
            </span>

            @if($attendances->hasMorePages())
                <a href="{{ $attendances->appends(request()->query())->nextPageUrl() }}" 
                   style="padding: 8px 12px; color: #007bff; background: white; border: 1px solid #dee2e6; border-radius: 4px; text-decoration: none;">
                   Next
                </a>
            @else
                <span style="padding: 8px 12px; color: #6c757d; background: #f8f9fa; border-radius: 4px;">Next</span>
            @endif
        </div>
        
        <div style="margin-top: 10px; color: #6c757d; font-size: 14px;">
            Showing {{ $attendances->firstItem() ?? 0 }} to {{ $attendances->lastItem() ?? 0 }} of {{ $attendances->total() }} results
        </div>
    </div>
    @endif

    <!-- Summary -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px;">
        <h6 style="margin-bottom: 15px; color: #2d3748;"><i class="fas fa-chart-bar"></i> Summary</h6>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #28a745;">{{ $attendances->where('status', 'present')->count() }}</div>
                <div style="color: #718096;">Present Days</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #dc3545;">{{ $attendances->where('status', 'absent')->count() }}</div>
                <div style="color: #718096;">Absent Days</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #ffc107;">{{ $attendances->where('status', 'late')->count() }}</div>
                <div style="color: #718096;">Late Days</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #667eea;">{{ $attendances->count() }}</div>
                <div style="color: #718096;">Total Records</div>
            </div>
        </div>
    </div>

    @else
    <div style="text-align:center;padding:40px;color:#718096;">
        <i class="fas fa-calendar-times" style="font-size:48px;margin-bottom:15px;"></i>
        <h6>No Attendance Records Found</h6>
        <p>No attendance records match your current filter criteria.</p>
        <a href="{{ route('employee.attendance.index') }}" class="btn btn-primary">
            <i class="fas fa-clock"></i> Go to Attendance
        </a>
    </div>
    @endif
</div>

@endsection
