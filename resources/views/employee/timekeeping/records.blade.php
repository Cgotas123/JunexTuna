@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-list"></i> Attendance Records
    </h1>

    <!-- Quick Mark Section -->
    <div class="card" style="margin-bottom: 20px;">
        <h3 style="color: #2d3748; margin-bottom: 15px;">
            <i class="fas fa-bolt"></i> Quick Mark Present/Absent
        </h3>
        <form method="POST" action="{{ route('timekeeping.quick-mark') }}">
            @csrf
            <div class="grid">
                <div>
                    <label>Date *</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="present">Mark as Present</option>
                        <option value="absent">Mark as Absent</option>
                    </select>
                </div>
                <div>
                    <label>Select Employees *</label>
                    <select name="employees[]" class="form-control" multiple style="height: 120px;" required>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">
                            {{ $employee->first_name }} {{ $employee->last_name }} - {{ $employee->department }}
                        </option>
                        @endforeach
                    </select>
                    <small style="color: #718096;">Hold Ctrl to select multiple employees</small>
                </div>
            </div>
            <div style="margin-top: 15px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Apply Quick Mark
                </button>
            </div>
        </form>
    </div>

    <!-- Filters -->
    <div class="card" style="margin-bottom: 20px;">
        <h3 style="color: #2d3748; margin-bottom: 15px;">Filter Records</h3>
        <form method="GET" action="{{ route('timekeeping.records') }}">
            <div class="grid">
                <div>
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div>
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div>
                    <label>Employee</label>
                    <select name="employee_id" class="form-control">
                        <option value="">All Employees</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                        <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                    </select>
                </div>
            </div>
            <div style="margin-top: 15px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-filter"></i> Apply Filters
                </button>
                <a href="{{ route('timekeeping.records') }}" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Action Buttons -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="color: #2d3748; margin: 0;">Attendance Records</h3>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('timekeeping.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Manual Record
                </a>
                <a href="{{ route('timekeeping.index') }}" class="btn btn-primary">
                    <i class="fas fa-clock"></i> Today's View
                </a>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div style="background: #48bb78; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f56565; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Bulk Actions Form -->
    <form id="bulkForm" action="{{ route('timekeeping.bulk-action') }}" method="POST" style="margin-bottom: 15px;">
        @csrf
        <div style="display: flex; gap: 10px; align-items: center;">
            <select name="action" class="form-control" style="width: auto;" required>
                <option value="">Bulk Actions</option>
                <option value="mark_present">Mark as Present</option>
                <option value="mark_absent">Mark as Absent</option>
                <option value="delete">Delete Selected</option>
            </select>
            <button type="submit" class="btn btn-warning" id="bulkActionBtn" disabled>
                <i class="fas fa-play"></i> Apply
            </button>
        </div>
    </form>

    <!-- Records Table -->
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Total Hours</th>
                        <th>Status</th>
                        <th>Late Minutes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td>
                            <input type="checkbox" name="attendance_ids[]" value="{{ $attendance->id }}" class="attendance-checkbox">
                        </td>
                        <td>
                            <strong>{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</strong>
                            <br>
                            <small style="color: #718096;">{{ $attendance->employee->department }}</small>
                        </td>
                        <td>
                            <strong>{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</strong>
                            <br>
                            <small style="color: #718096;">{{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</small>
                        </td>
                        <td>
                            @if($attendance->clock_in)
                                {{ \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') }}
                                @if($attendance->late_minutes > 0)
                                    <br>
                                    <span style="color: #e53e3e; font-size: 11px;">Late {{ $attendance->late_minutes }}m</span>
                                @endif
                            @else
                                <span style="color: #a0aec0;">-</span>
                            @endif
                        </td>
                        <td>
                            @if($attendance->clock_out)
                                {{ \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') }}
                            @else
                                <span style="color: #a0aec0;">-</span>
                            @endif
                        </td>
                        <td>
                            @if($attendance->total_hours > 0)
                                <strong>{{ number_format($attendance->total_hours, 2) }} hrs</strong>
                            @else
                                <span style="color: #a0aec0;">-</span>
                            @endif
                        </td>
                        <td>
                            <span style="padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;
                                background: {{ $attendance->status == 'present' ? '#48bb78' : ($attendance->status == 'absent' ? '#f56565' : ($attendance->status == 'late' ? '#ed8936' : '#a0aec0')) }};
                                color: white;">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                        <td>
                            @if($attendance->late_minutes > 0)
                                <span style="color: #e53e3e;">{{ $attendance->late_minutes }}m</span>
                            @else
                                <span style="color: #48bb78;">On time</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('timekeeping.edit', $attendance) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('timekeeping.destroy', $attendance) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this attendance record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: #718096;">
                            <i class="fas fa-clock fa-3x" style="margin-bottom: 20px; opacity: 0.5;"></i>
                            <br>
                            No attendance records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($attendances->hasPages())
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $attendances->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    // Bulk selection functionality
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.attendance-checkbox');
        const bulkActionBtn = document.getElementById('bulkActionBtn');

        // Select all checkboxes
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            updateBulkActionButton();
        });

        // Update select all when individual checkboxes change
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateBulkActionButton();
                selectAll.checked = [...checkboxes].every(cb => cb.checked);
            });
        });

        // Enable/disable bulk action button
        function updateBulkActionButton() {
            const checkedCount = [...checkboxes].filter(cb => cb.checked).length;
            bulkActionBtn.disabled = checkedCount === 0;
        }

        // Bulk form submission confirmation
        document.getElementById('bulkForm').addEventListener('submit', function(e) {
            const actionSelect = this.querySelector('select[name="action"]');
            const action = actionSelect.value;
            const checkedCount = [...checkboxes].filter(cb => cb.checked).length;
            
            if (action === 'delete') {
                if (!confirm(`Are you sure you want to delete ${checkedCount} attendance record(s)?`)) {
                    e.preventDefault();
                }
            } else if (action === 'mark_present' || action === 'mark_absent') {
                const status = action === 'mark_present' ? 'present' : 'absent';
                if (!confirm(`Are you sure you want to mark ${checkedCount} record(s) as ${status}?`)) {
                    e.preventDefault();
                }
            }
        });
    });
</script>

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
    .btn-primary { background: #667eea; color: white; }
    .btn-danger { background: #f56565; color: white; }
    .btn-sm { padding: 6px 12px; font-size: 12px; }
    
    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        font-size: 14px;
    }
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px;
        border-radius: 10px;
        color: white;
        box-shadow: 0 4px 15px rgba(102,126,234,0.3);
    }
    .stat-card i {
        font-size: 32px;
        margin-bottom: 10px;
        opacity: 0.9;
    }
    .stat-card h3 {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
        opacity: 0.9;
    }
    .stat-card .number {
        font-size: 28px;
        font-weight: 700;
    }
    
    .grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
    
    .card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .page-title {
        color: #2d3748;
        font-size: 32px;
        margin-bottom: 30px;
    }
</style>
@endsection