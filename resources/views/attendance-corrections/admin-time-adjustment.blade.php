<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Time Adjustment - JunexPayroll</title>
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
            padding: 20px 0;
        }
        
        .admin-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 0 auto;
            max-width: 1400px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem;
            position: relative;
        }
        
        .header-actions {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        
        .time-adjustment-form {
            padding: 2rem;
        }
        
        .employee-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            margin-bottom: 10px;
        }
        
        .employee-card:hover {
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .employee-card.selected {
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
        
        .btn-adjust {
            background: linear-gradient(135deg, var(--success), #2ecc71);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-adjust:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }
        
        .history-item {
            border-left: 4px solid var(--warning);
            background: #fffbf0;
            margin-bottom: 1rem;
            padding: 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .history-item:hover {
            transform: translateX(5px);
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
        
        .section-title {
            border-bottom: 2px solid var(--light);
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: var(--primary);
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .employee-status {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        
        .status-active {
            background-color: var(--success);
        }
        
        .status-inactive {
            background-color: var(--danger);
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
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .employee-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light);
        }
        
        @media (max-width: 768px) {
            .admin-header {
                padding: 1.5rem 1rem;
            }
            
            .time-adjustment-form {
                padding: 1.5rem;
            }
            
            .header-actions {
                position: static;
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-container">
            <!-- Header -->
            <div class="admin-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1><i class="fas fa-user-cog"></i> Admin Time Adjustment</h1>
                        <p class="lead mb-0">Manage and adjust employee attendance records</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-light me-2">
                            <i class="fas fa-bell"></i> Notifications
                            <span class="notification-badge">3</span>
                        </button>
                        <button class="btn btn-outline-light">
                            <i class="fas fa-cog"></i> Settings
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="time-adjustment-form">
                <div class="row">
                    <!-- Left Column - Employee Selection & Stats -->
                    <div class="col-lg-4">
                        <!-- Quick Stats -->
                        <div class="row">
                            <div class="col-md-6 col-lg-12">
                                <div class="stats-card">
                                    <div class="stats-number">24</div>
                                    <div class="stats-label">Pending Requests</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-12">
                                <div class="stats-card">
                                    <div class="stats-number">156</div>
                                    <div class="stats-label">This Month</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Employee Selection -->
                        <div class="mb-4">
                            <h4 class="section-title"><i class="fas fa-users"></i> Select Employee</h4>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" placeholder="Search employees..." id="employeeSearch">
                            </div>
                            
                            <div class="employee-list" style="max-height: 400px; overflow-y: auto;">
                                <!-- Employee cards will be populated here -->
                                <div class="employee-card p-3" data-employee-id="1">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 position-relative">
                                            <img src="https://ui-avatars.com/api/?name=John+Doe&background=3498db&color=fff" 
                                                 class="employee-avatar" alt="Employee">
                                            <span class="employee-status status-active"></span>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">John Doe</h6>
                                            <small class="text-muted">EMP001 - Development</small>
                                            <div class="mt-1">
                                                <span class="badge bg-primary">Full-time</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="employee-card p-3" data-employee-id="2">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 position-relative">
                                            <img src="https://ui-avatars.com/api/?name=Jane+Smith&background=e74c3c&color=fff" 
                                                 class="employee-avatar" alt="Employee">
                                            <span class="employee-status status-active"></span>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">Jane Smith</h6>
                                            <small class="text-muted">EMP002 - Marketing</small>
                                            <div class="mt-1">
                                                <span class="badge bg-success">Part-time</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="employee-card p-3" data-employee-id="3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 position-relative">
                                            <img src="https://ui-avatars.com/api/?name=Robert+Johnson&background=27ae60&color=fff" 
                                                 class="employee-avatar" alt="Employee">
                                            <span class="employee-status status-inactive"></span>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">Robert Johnson</h6>
                                            <small class="text-muted">EMP003 - Sales</small>
                                            <div class="mt-1">
                                                <span class="badge bg-warning">On Leave</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Adjustments -->
                        <div class="mt-4">
                            <h5 class="section-title"><i class="fas fa-history"></i> Recent Adjustments</h5>
                            <div class="history-item">
                                <small class="text-muted">Today, 10:30 AM</small>
                                <div class="fw-bold">John Doe</div>
                                <div class="time-comparison">
                                    <span class="time-old">8:00 AM</span>
                                    <span class="comparison-arrow"><i class="fas fa-arrow-right"></i></span>
                                    <span class="time-new">8:15 AM</span>
                                </div>
                                <span class="badge bg-warning">Pending</span>
                            </div>
                            <div class="history-item">
                                <small class="text-muted">Yesterday, 3:45 PM</small>
                                <div class="fw-bold">Jane Smith</div>
                                <div class="time-comparison">
                                    <span class="time-old">5:00 PM</span>
                                    <span class="comparison-arrow"><i class="fas fa-arrow-right"></i></span>
                                    <span class="time-new">5:30 PM</span>
                                </div>
                                <span class="badge bg-success">Approved</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Time Adjustment Form -->
                    <div class="col-lg-8">
                        <div class="selected-employee-info bg-light p-4 rounded mb-4" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4>Adjust Time for: <span id="selectedEmployeeName">-</span></h4>
                                    <p class="text-muted mb-0" id="selectedEmployeeDetails">Select an employee to adjust their time</p>
                                </div>
                                <div>
                                    <span class="badge bg-info" id="employeeStatusBadge">-</span>
                                </div>
                            </div>
                        </div>

                        <form id="timeAdjustmentForm">
                            <!-- Date Selection & Type -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Select Date</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" id="adjustmentDate" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Adjustment Type</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-tasks"></i></span>
                                        <select class="form-select" id="adjustmentType" required>
                                            <option value="">Select type...</option>
                                            <option value="clock_in">Clock In Only</option>
                                            <option value="clock_out">Clock Out Only</option>
                                            <option value="both">Both Clock In & Out</option>
                                            <option value="full_day">Full Day Adjustment</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Current Times -->
                            <div class="time-input-group">
                                <h5><i class="fas fa-clock"></i> Current Recorded Times</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Current Clock In</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-sign-in-alt"></i></span>
                                            <input type="text" class="form-control" id="currentClockIn" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Current Clock Out</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-sign-out-alt"></i></span>
                                            <input type="text" class="form-control" id="currentClockOut" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- New Times -->
                            <div class="time-input-group">
                                <h5><i class="fas fa-edit"></i> New Times</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">New Clock In Time</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                                            <input type="time" class="form-control" id="newClockIn">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">New Clock Out Time</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                                            <input type="time" class="form-control" id="newClockOut">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Reason & Notes -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Reason for Adjustment</label>
                                <textarea class="form-control" id="adjustmentReason" rows="3" 
                                          placeholder="Explain why this adjustment is needed..." required></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Admin Notes (Optional)</label>
                                <textarea class="form-control" id="adminNotes" rows="2" 
                                          placeholder="Add any internal notes..."></textarea>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <button type="reset" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-redo"></i> Reset Form
                                </button>
                                <button type="submit" class="btn btn-adjust text-white">
                                    <i class="fas fa-check-circle"></i> Apply Adjustment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Employee data for simulation
        const employees = {
            1: {
                name: "John Doe",
                details: "EMP001 - Development Department",
                status: "Active",
                statusBadge: "bg-success",
                currentClockIn: "08:00 AM",
                currentClockOut: "05:00 PM"
            },
            2: {
                name: "Jane Smith",
                details: "EMP002 - Marketing Department",
                status: "Active",
                statusBadge: "bg-success",
                currentClockIn: "08:30 AM",
                currentClockOut: "05:30 PM"
            },
            3: {
                name: "Robert Johnson",
                details: "EMP003 - Sales Department",
                status: "On Leave",
                statusBadge: "bg-warning",
                currentClockIn: "09:00 AM",
                currentClockOut: "06:00 PM"
            }
        };

        // Employee selection functionality
        document.querySelectorAll('.employee-card').forEach(card => {
            card.addEventListener('click', function() {
                // Remove selected class from all cards
                document.querySelectorAll('.employee-card').forEach(c => {
                    c.classList.remove('selected');
                });
                
                // Add selected class to clicked card
                this.classList.add('selected');
                
                // Get employee ID
                const employeeId = this.getAttribute('data-employee-id');
                const employee = employees[employeeId];
                
                // Update selected employee info
                document.getElementById('selectedEmployeeName').textContent = employee.name;
                document.getElementById('selectedEmployeeDetails').textContent = employee.details;
                document.getElementById('employeeStatusBadge').textContent = employee.status;
                document.getElementById('employeeStatusBadge').className = `badge ${employee.statusBadge}`;
                document.querySelector('.selected-employee-info').style.display = 'block';
                
                // Set current times
                document.getElementById('currentClockIn').value = employee.currentClockIn;
                document.getElementById('currentClockOut').value = employee.currentClockOut;
                
                // Enable form fields
                document.getElementById('adjustmentDate').disabled = false;
                document.getElementById('adjustmentType').disabled = false;
                document.getElementById('newClockIn').disabled = false;
                document.getElementById('newClockOut').disabled = false;
                document.getElementById('adjustmentReason').disabled = false;
            });
        });

        // Employee search functionality
        document.getElementById('employeeSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            document.querySelectorAll('.employee-card').forEach(card => {
                const name = card.querySelector('h6').textContent.toLowerCase();
                const details = card.querySelector('small').textContent.toLowerCase();
                if (name.includes(searchTerm) || details.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Form submission
        document.getElementById('timeAdjustmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            const employeeSelected = document.querySelector('.employee-card.selected');
            if (!employeeSelected) {
                alert('Please select an employee first.');
                return;
            }
            
            // Get form data
            const employeeId = employeeSelected.getAttribute('data-employee-id');
            const employeeName = employees[employeeId].name;
            const adjustmentDate = document.getElementById('adjustmentDate').value;
            const adjustmentType = document.getElementById('adjustmentType').value;
            const newClockIn = document.getElementById('newClockIn').value;
            const newClockOut = document.getElementById('newClockOut').value;
            const reason = document.getElementById('adjustmentReason').value;
            
            // Show success message with details
            alert(`Time adjustment submitted successfully!\n\nEmployee: ${employeeName}\nDate: ${adjustmentDate}\nType: ${adjustmentType}\nNew Clock In: ${newClockIn || 'N/A'}\nNew Clock Out: ${newClockOut || 'N/A'}`);
            
            // Reset form
            this.reset();
            document.querySelector('.selected-employee-info').style.display = 'none';
            document.querySelectorAll('.employee-card').forEach(c => {
                c.classList.remove('selected');
            });
            
            // Disable form fields until employee is selected again
            document.getElementById('adjustmentDate').disabled = true;
            document.getElementById('adjustmentType').disabled = true;
            document.getElementById('newClockIn').disabled = true;
            document.getElementById('newClockOut').disabled = true;
            document.getElementById('adjustmentReason').disabled = true;
        });

        // Set default date to today
        document.getElementById('adjustmentDate').valueAsDate = new Date();
        
        // Initially disable form fields until employee is selected
        document.getElementById('adjustmentDate').disabled = true;
        document.getElementById('adjustmentType').disabled = true;
        document.getElementById('newClockIn').disabled = true;
        document.getElementById('newClockOut').disabled = true;
        document.getElementById('adjustmentReason').disabled = true;
    </script>
</body>
</html>