<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Correction - JunexPayroll</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .page-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 2rem auto;
            max-width: 1200px;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem;
        }
        
        .form-container {
            padding: 2rem;
        }
        
        .time-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s ease;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .time-card:hover {
            border-color: var(--secondary);
        }
        
        .time-comparison {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0;
            padding: 10px;
            background: white;
            border-radius: 8px;
            border: 1px solid var(--light);
        }
        
        .time-old {
            color: var(--danger);
            text-decoration: line-through;
        }
        
        .time-new {
            color: var(--success);
            font-weight: bold;
        }
        
        .comparison-arrow {
            color: var(--secondary);
            font-size: 1.5rem;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--success), #2ecc71);
            border: none;
            padding: 15px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }
        
        .info-box {
            background: #e8f4fd;
            border-left: 4px solid var(--secondary);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .attendance-option {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .attendance-option:hover {
            border-color: var(--secondary);
            background: #f8f9fa;
        }
        
        .attendance-option.selected {
            border-color: var(--success);
            background: linear-gradient(135deg, #f8fff9 0%, #e8f5e8 100%);
        }
        
        .time-input-group {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            border-left: 4px solid var(--secondary);
            margin-bottom: 1.5rem;
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            margin-bottom: 1.5rem;
            border-top: 4px solid var(--secondary);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="page-container">
            <!-- Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1><i class="fas fa-edit"></i> Attendance Correction Request</h1>
                        <p class="lead mb-0">Request changes to your attendance records</p>
                    </div>
                    <div>
                        <a href="{{ route('attendance.corrections') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left me-2"></i> Back to Corrections
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="form-container">
                <div class="row">
                    <!-- Left Column - Info & Stats -->
                    <div class="col-lg-4">
                        <!-- Quick Stats -->
                        <div class="stats-card">
                            <div class="stats-number">{{ $pendingCount ?? 0 }}</div>
                            <div class="stats-label">Pending Requests</div>
                        </div>
                        
                        <div class="stats-card">
                            <div class="stats-number">{{ $approvedCount ?? 0 }}</div>
                            <div class="stats-label">Approved This Month</div>
                        </div>

                        <!-- Information Box -->
                        <div class="info-box">
                            <h5><i class="fas fa-info-circle"></i> Important Information</h5>
                            <ul class="mt-3 ps-3">
                                <li>Corrections are reviewed within 24-48 hours</li>
                                <li>Provide a clear reason for your request</li>
                                <li>Ensure corrected times are accurate</li>
                                <li>You will be notified once processed</li>
                            </ul>
                        </div>

                        <!-- Recent Activity -->
                        <div class="mt-4">
                            <h5><i class="fas fa-history"></i> Recent Activity</h5>
                            <div class="history-item mt-3">
                                <small class="text-muted">Today, 10:30 AM</small>
                                <div class="fw-bold">Clock In Adjustment</div>
                                <div class="time-comparison">
                                    <span class="time-old">8:00 AM</span>
                                    <span class="comparison-arrow"><i class="fas fa-arrow-right"></i></span>
                                    <span class="time-new">8:15 AM</span>
                                </div>
                                <span class="badge bg-warning">Pending</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Correction Form -->
                    <div class="col-lg-8">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Please fix the following errors:</strong>
                                </div>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('attendance.corrections.store') }}" id="correctionForm">
                            @csrf

                            <!-- Employee Selection (for admins) -->
                            @if(auth()->user()->is_admin)
                            <div class="mb-4">
                                <label for="employee_id" class="form-label fw-bold">Select Employee *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <select class="form-select" id="employee_id" name="employee_id" required>
                                        <option value="">Select Employee...</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->employee_id }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @else
                                <input type="hidden" name="employee_id" value="{{ auth()->id() }}">
                            @endif

                            <!-- Attendance Date Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Select Attendance Date *</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                    <select class="form-select" id="attendance_id" name="attendance_id" required>
                                        <option value="">Select Attendance Record...</option>
                                        @foreach($attendances as $attendance)
                                            <option value="{{ $attendance->id }}" 
                                                    data-clock-in="{{ $attendance->clock_in }}" 
                                                    data-clock-out="{{ $attendance->clock_out }}"
                                                    data-date="{{ $attendance->date->format('Y-m-d') }}"
                                                    {{ old('attendance_id') == $attendance->id ? 'selected' : '' }}>
                                                {{ $attendance->date->format('M d, Y') }} - 
                                                In: {{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') : 'Not clocked in' }} | 
                                                Out: {{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') : 'Not clocked out' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @if($attendances->isEmpty())
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        No attendance records found for the last 30 days. Please ensure you have clocked in/out.
                                    </div>
                                @endif
                            </div>

                            <!-- Current Recorded Times -->
                            <div class="time-card">
                                <h5><i class="fas fa-clock"></i> Current Recorded Times</h5>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="current-time-box text-center">
                                            <label class="form-label text-muted">Current Clock In</label>
                                            <div class="current-time-value" id="currentClockInDisplay">
                                                No record selected
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="current-time-box text-center">
                                            <label class="form-label text-muted">Current Clock Out</label>
                                            <div class="current-time-value" id="currentClockOutDisplay">
                                                No record selected
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Corrected Times -->
                            <div class="time-input-group">
                                <h5><i class="fas fa-edit"></i> Corrected Times *</h5>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="requested_clock_in" class="form-label">Correct Clock In Time *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-sign-in-alt"></i></span>
                                                <input type="time" class="form-control" id="requested_clock_in" 
                                                       name="requested_clock_in" value="{{ old('requested_clock_in') }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="requested_clock_out" class="form-label">Correct Clock Out Time *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-sign-out-alt"></i></span>
                                                <input type="time" class="form-control" id="requested_clock_out" 
                                                       name="requested_clock_out" value="{{ old('requested_clock_out') }}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Correction Date -->
                            <div class="mb-4">
                                <label for="correction_date" class="form-label fw-bold">Correction Date *</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                    <input type="date" class="form-control" id="correction_date" 
                                           name="correction_date" value="{{ old('correction_date', date('Y-m-d')) }}" required>
                                </div>
                            </div>

                            <!-- Reason for Correction -->
                            <div class="mb-4">
                                <label for="reason" class="form-label fw-bold">Reason for Correction *</label>
                                <textarea class="form-control" id="reason" name="reason" rows="4" 
                                          placeholder="Please explain why you need this time correction (e.g., forgot to clock in/out, system error, emergency situation, etc.)" 
                                          required>{{ old('reason') }}</textarea>
                                <div class="form-text">Provide a detailed explanation to help expedite the approval process.</div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-submit text-white">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Correction Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const attendanceSelect = document.getElementById('attendance_id');
            const currentClockInDisplay = document.getElementById('currentClockInDisplay');
            const currentClockOutDisplay = document.getElementById('currentClockOutDisplay');
            const requestedClockIn = document.getElementById('requested_clock_in');
            const requestedClockOut = document.getElementById('requested_clock_out');
            const correctionDate = document.getElementById('correction_date');
            const form = document.getElementById('correctionForm');

            // Update displays when attendance record is selected
            attendanceSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const clockIn = selectedOption.getAttribute('data-clock-in');
                const clockOut = selectedOption.getAttribute('data-clock-out');
                const recordDate = selectedOption.getAttribute('data-date');

                // Display current times
                if (clockIn && clockIn !== 'null') {
                    currentClockInDisplay.textContent = formatTimeForDisplay(clockIn);
                    currentClockInDisplay.className = 'current-time-value text-success fw-bold';
                } else {
                    currentClockInDisplay.textContent = 'Not clocked in';
                    currentClockInDisplay.className = 'current-time-value text-danger';
                }

                if (clockOut && clockOut !== 'null') {
                    currentClockOutDisplay.textContent = formatTimeForDisplay(clockOut);
                    currentClockOutDisplay.className = 'current-time-value text-success fw-bold';
                } else {
                    currentClockOutDisplay.textContent = 'Not clocked out';
                    currentClockOutDisplay.className = 'current-time-value text-danger';
                }

                // Pre-fill corrected times with current times
                if (clockIn && clockIn !== 'null') {
                    requestedClockIn.value = formatTimeForInput(clockIn);
                } else {
                    requestedClockIn.value = '09:00'; // Default time if no clock in
                }
                
                if (clockOut && clockOut !== 'null') {
                    requestedClockOut.value = formatTimeForInput(clockOut);
                } else {
                    requestedClockOut.value = '17:00'; // Default time if no clock out
                }

                // Set correction date to match selected attendance date
                if (recordDate) {
                    correctionDate.value = recordDate;
                }
            });

            // Format time for display (12-hour format)
            function formatTimeForDisplay(timeString) {
                if (!timeString || timeString === 'null') return 'N/A';
                try {
                    const time = new Date('1970-01-01T' + timeString + 'Z');
                    return time.toLocaleTimeString('en-US', { 
                        hour12: true, 
                        hour: '2-digit', 
                        minute: '2-digit'
                    });
                } catch (e) {
                    return 'Invalid time';
                }
            }

            // Format time for input (24-hour format)
            function formatTimeForInput(timeString) {
                if (!timeString || timeString === 'null') return '';
                try {
                    const time = new Date('1970-01-01T' + timeString + 'Z');
                    return time.toLocaleTimeString('en-US', { 
                        hour12: false, 
                        hour: '2-digit', 
                        minute: '2-digit'
                    });
                } catch (e) {
                    return '';
                }
            }

            // Form validation
            form.addEventListener('submit', function(e) {
                const clockIn = requestedClockIn.value;
                const clockOut = requestedClockOut.value;
                
                if (clockIn && clockOut && clockIn >= clockOut) {
                    e.preventDefault();
                    showAlert('Error: Clock Out time must be after Clock In time.', 'danger');
                    requestedClockOut.focus();
                    return false;
                }

                if (!attendanceSelect.value) {
                    e.preventDefault();
                    showAlert('Error: Please select an attendance record.', 'danger');
                    attendanceSelect.focus();
                    return false;
                }
                
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                submitBtn.disabled = true;
            });

            // Show alert message
            function showAlert(message, type) {
                // Remove existing alerts
                const existingAlert = document.querySelector('.alert-dismissible');
                if (existingAlert) {
                    existingAlert.remove();
                }
                
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                form.prepend(alertDiv);
            }

            // Trigger change on page load if there's a selected value
            if (attendanceSelect.value) {
                attendanceSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>