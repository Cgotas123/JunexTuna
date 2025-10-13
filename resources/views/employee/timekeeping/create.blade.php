@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-plus"></i> Add Manual Attendance Record
    </h1>

    <div class="card">
        <form action="{{ route('timekeeping.store') }}" method="POST">
            @csrf
            
            <div class="grid">
                <div>
                    <label>Employee *</label>
                    <select name="employee_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->first_name }} {{ $employee->last_name }} - {{ $employee->department }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Date *</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="grid" style="margin-top: 15px;">
                <div>
                    <label>Clock In Time *</label>
                    <input type="time" name="clock_in" class="form-control" value="{{ old('clock_in', '09:00') }}" required>
                </div>
                <div>
                    <label>Clock Out Time</label>
                    <input type="time" name="clock_out" class="form-control" value="{{ old('clock_out', '17:00') }}">
                </div>
            </div>

            <div style="margin-top: 20px;">
                <label>Status *</label>
                <select name="status" class="form-control" required>
                    <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>Late</option>
                    <option value="half_day" {{ old('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                </select>
            </div>

            <div style="margin-top: 20px;">
                <label>Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Optional notes about this attendance record">{{ old('notes') }}</textarea>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save Attendance Record
                </button>
                <a href="{{ route('timekeeping.records') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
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
    .grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection