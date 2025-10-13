@extends('admin.layout.app')

@section('title', 'Request Attendance Correction')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-edit"></i> Request Attendance Correction
</div>

@if($errors->any())
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i> <strong>Please fix the following errors:</strong>
    <ul style="margin-top: 10px; margin-left: 20px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
</div>
@endif

<div style="background:#e3f2fd;border:1px solid #90caf9;color:#1565c0;padding:20px;border-radius:8px;margin-bottom:20px;">
    <strong>📌 Important Notes:</strong>
    <ul style="margin-left: 20px; margin-top: 10px;">
        <li>You can only request corrections for the last 30 days</li>
        <li>Provide a clear reason for your correction request</li>
        <li>Requests require manager approval</li>
    </ul>
</div>

<div class="card">
    <h5><i class="fas fa-clock"></i> Request Attendance Correction</h5>
    <form action="{{ route('employee.corrections.store') }}" method="POST">
            @csrf

        <div style="margin-bottom: 20px;">
            <label class="form-label" for="attendance_id">
                Select Date <span style="color: #dc3545;">*</span>
            </label>
            <select name="attendance_id" id="attendance_id" class="form-control" required onchange="updateCurrentTimes()">
                <option value="">-- Select a date --</option>
                @foreach($attendances as $attendance)
                    <option value="{{ $attendance->id }}" 
                            data-clock-in="{{ $attendance->clock_in ? $attendance->clock_in->format('H:i') : '' }}"
                            data-clock-out="{{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '' }}"
                            data-date="{{ $attendance->date->format('Y-m-d') }}">
                        {{ $attendance->date->format('F d, Y') }} 
                        ({{ $attendance->status }})
                    </option>
                @endforeach
            </select>
            <small style="color: #718096; margin-top: 5px; display: block;">Select the date you want to request a correction for</small>
            @error('attendance_id')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
            
            <!-- Hidden field for correction date -->
            <input type="hidden" name="correction_date" id="correction_date" required>
            @error('correction_date')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
            
            <div id="currentTimesDisplay" style="display: none; background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 10px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <div style="font-size: 12px; color: #718096; margin-bottom: 5px;">Current Clock In</div>
                        <div style="font-weight: 600; color: #2d3748;" id="displayClockIn">-</div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #718096; margin-bottom: 5px;">Current Clock Out</div>
                        <div style="font-weight: 600; color: #2d3748;" id="displayClockOut">-</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label class="form-label" for="requested_clock_in">
                Requested Clock In Time <span style="color: #dc3545;">*</span>
            </label>
            <input type="time" name="requested_clock_in" id="requested_clock_in" class="form-control" required>
            <small style="color: #718096; margin-top: 5px; display: block;">Enter the correct clock in time</small>
            @error('requested_clock_in')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label class="form-label" for="requested_clock_out">
                Requested Clock Out Time <span style="color: #dc3545;">*</span>
            </label>
            <input type="time" name="requested_clock_out" id="requested_clock_out" class="form-control" required>
            <small style="color: #718096; margin-top: 5px; display: block;">Enter the correct clock out time</small>
            @error('requested_clock_out')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label class="form-label" for="reason">
                Reason for Correction <span style="color: #dc3545;">*</span>
            </label>
            <textarea name="reason" id="reason" class="form-control" required placeholder="Please provide a detailed explanation for this correction request..." style="min-height: 100px;">{{ old('reason') }}</textarea>
            <small style="color: #718096; margin-top: 5px; display: block;">Minimum 10 characters. Be specific about why you need this correction.</small>
            @error('reason')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Submit Request
            </button>
            <a href="{{ route('employee.corrections.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
function updateCurrentTimes() {
    const select = document.getElementById('attendance_id');
    const selectedOption = select.options[select.selectedIndex];
    const display = document.getElementById('currentTimesDisplay');
    const correctionDateField = document.getElementById('correction_date');
    
    if (selectedOption.value) {
        const clockIn = selectedOption.getAttribute('data-clock-in');
        const clockOut = selectedOption.getAttribute('data-clock-out');
        const date = selectedOption.getAttribute('data-date');
        
        // Set the correction date
        correctionDateField.value = date;
        
        document.getElementById('displayClockIn').textContent = clockIn || 'Not clocked in';
        document.getElementById('displayClockOut').textContent = clockOut || 'Not clocked out';
        
        // Pre-fill the requested times with current times
        if (clockIn) {
            document.getElementById('requested_clock_in').value = clockIn;
        }
        if (clockOut) {
            document.getElementById('requested_clock_out').value = clockOut;
        }
        
        display.style.display = 'block';
    } else {
        correctionDateField.value = '';
        display.style.display = 'none';
    }
}
</script>

@endsection