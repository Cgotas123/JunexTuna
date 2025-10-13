@extends('admin.layout.app')

@section('title', 'Request Leave')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-calendar-plus"></i> Request Leave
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
        <li>Leave requests must be submitted at least 1 day in advance</li>
        <li>Provide a clear reason for your leave request</li>
        <li>Requests require manager approval</li>
        <li>Weekend-only leave requests are not allowed</li>
    </ul>
</div>

<div class="card">
    <h5><i class="fas fa-calendar-alt"></i> Submit Leave Request</h5>
    <form action="{{ route('employee.leaves.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 20px;">
            <label class="form-label" for="type">
                Leave Type <span style="color: #dc3545;">*</span>
            </label>
            <select name="type" id="type" class="form-control" required>
                <option value="">-- Select Leave Type --</option>
                <option value="sick" {{ old('type') == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                <option value="vacation" {{ old('type') == 'vacation' ? 'selected' : '' }}>Vacation Leave</option>
                <option value="personal" {{ old('type') == 'personal' ? 'selected' : '' }}>Personal Leave</option>
                <option value="emergency" {{ old('type') == 'emergency' ? 'selected' : '' }}>Emergency Leave</option>
            </select>
            <small style="color: #718096; margin-top: 5px; display: block;">Select the type of leave you are requesting</small>
            @error('type')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label class="form-label" for="start_date">
                    Start Date <span style="color: #dc3545;">*</span>
                </label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                <small style="color: #718096; margin-top: 5px; display: block;">First day of leave</small>
                @error('start_date')
                    <small style="color: #dc3545;">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <label class="form-label" for="end_date">
                    End Date <span style="color: #dc3545;">*</span>
                </label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                <small style="color: #718096; margin-top: 5px; display: block;">Last day of leave</small>
                @error('end_date')
                    <small style="color: #dc3545;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label class="form-label" for="reason">
                Reason for Leave <span style="color: #dc3545;">*</span>
            </label>
            <textarea name="reason" id="reason" class="form-control" required placeholder="Please provide a detailed reason for your leave request..." style="min-height: 100px;">{{ old('reason') }}</textarea>
            <small style="color: #718096; margin-top: 5px; display: block;">Minimum 10 characters. Be specific about why you need this leave.</small>
            @error('reason')
                <small style="color: #dc3545;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Submit Request
            </button>
            <a href="{{ route('employee.leaves.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
// Auto-update end date when start date changes
document.getElementById('start_date').addEventListener('change', function() {
    const startDate = this.value;
    const endDateInput = document.getElementById('end_date');
    
    if (startDate) {
        endDateInput.min = startDate;
        if (endDateInput.value && endDateInput.value < startDate) {
            endDateInput.value = startDate;
        }
    }
});
</script>

@endsection
