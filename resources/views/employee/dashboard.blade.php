<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Junex Tuna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
            color: white;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            padding-left: 25px;
        }
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            border-left: 4px solid #fff;
        }
        .main-content {
            padding: 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 4px solid #667eea;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card i {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 15px;
        }
        .clock-buttons .btn {
            font-size: 1.2rem;
            padding: 15px 30px;
            margin: 10px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3 text-center">
                    <h4 class="text-white">Junex Tuna</h4>
                    <p class="text-white-50 mb-0">Employee Portal</p>
                </div>
                <nav class="nav flex-column mt-3">
                    <a class="nav-link active" href="{{ route('employee.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="{{ route('employee.attendance.index') }}">
                        <i class="fas fa-clock me-2"></i>Attendance
                    </a>
                    <a class="nav-link" href="{{ route('employee.attendance.history') }}">
                        <i class="fas fa-history me-2"></i>Attendance History
                    </a>
                    <a class="nav-link" href="{{ route('employee.corrections.index') }}">
                        <i class="fas fa-edit me-2"></i>Attendance Corrections
                    </a>
                    <a class="nav-link" href="{{ route('employee.leaves.index') }}">
                        <i class="fas fa-umbrella-beach me-2"></i>Leave Requests
                    </a>
                    <!-- Employee List Section -->
                    <div class="mt-4">
                        <div class="nav-link" data-bs-toggle="collapse" data-bs-target="#employeeList" aria-expanded="false">
                            <i class="fas fa-users me-2"></i>Employee Directory
                            <i class="fas fa-chevron-down ms-auto"></i>
                        </div>
                        <div class="collapse" id="employeeList">
                            <div class="px-3 py-2" style="background: rgba(255,255,255,0.1);">
                                @if(isset($employees) && $employees->count() > 0)
                                    @foreach($employees as $emp)
                                        <div class="employee-item mb-2 p-2" style="background: rgba(255,255,255,0.1); border-radius: 5px;">
                                            <div class="fw-bold">{{ $emp->first_name }} {{ $emp->last_name }}</div>
                                            <div class="small">{{ $emp->position }}</div>
                                            <div class="small text-success">₱{{ number_format($emp->base_salary, 2) }}</div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted small">
                                        <i class="fas fa-users mb-2"></i><br>
                                        No employees found
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Welcome Card -->
                <div class="welcome-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1>Welcome, {{ Auth::user()->name }}! 👋</h1>
                            <p class="mb-0">Here's your employee dashboard for managing your attendance and requests.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="bg-white text-dark rounded p-3 d-inline-block">
                                <h4 class="mb-0" id="current-time">{{ now()->format('h:i:s A') }}</h4>
                                <small class="text-muted">{{ now()->format('l, F d, Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Time Clock Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="fas fa-clock me-2"></i>Time Clock</h5>
                            </div>
                            <div class="card-body text-center clock-buttons">
                                <form method="POST" action="{{ route('employee.attendance.clock-in') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>Clock In
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('employee.attendance.clock-out') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-lg">
                                        <i class="fas fa-sign-out-alt me-2"></i>Clock Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-calendar-check"></i>
                            <h3>0</h3>
                            <p class="text-muted mb-0">Present Days This Month</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-business-time"></i>
                            <h3>0h</h3>
                            <p class="text-muted mb-0">Total Hours This Month</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-hourglass-half"></i>
                            <h3>0</h3>
                            <p class="text-muted mb-0">Pending Corrections</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="fas fa-running"></i>
                            <h3>0</h3>
                            <p class="text-muted mb-0">Late Days This Month</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <a href="{{ route('employee.corrections.index') }}" class="btn btn-primary btn-lg me-3">
                                    <i class="fas fa-edit me-2"></i>Attendance Corrections
                                </a>
                                <a href="{{ route('employee.leaves.index') }}" class="btn btn-info btn-lg me-3">
                                    <i class="fas fa-umbrella-beach me-2"></i>Leave Requests
                                </a>
                                <a href="{{ route('employee.attendance.history') }}" class="btn btn-success btn-lg me-3">
                                    <i class="fas fa-history me-2"></i>View Attendance History
                                </a>
                                <a href="{{ route('employee.attendance.index') }}" class="btn btn-warning btn-lg">
                                    <i class="fas fa-clock me-2"></i>Go to Attendance Page
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-tasks me-2"></i>Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Today's Attendance</h6>
                                            <small class="text-muted">Just now</small>
                                        </div>
                                        <p class="mb-1">No attendance recorded today</p>
                                    </div>
                                    <div class="list-group-item">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">Correction Requests</h6>
                                            <small class="text-muted">No pending requests</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>This Week Summary</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">No data available for this week.</p>
                                <div class="progress mb-2">
                                    <div class="progress-bar" role="progressbar" style="width: 0%">0%</div>
                                </div>
                                <small class="text-muted">Weekly attendance completion</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            document.getElementById('current-time').textContent = timeString;
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>