<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Junex Payroll System - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {margin:0;padding:0;box-sizing:border-box;}
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7fafc;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
        }
        .navbar h2 {color:white;font-size:24px;}
        .navbar-right {display:flex;align-items:center;gap:20px;}
        .user-name {color:white;font-weight:500;}
        .logout-btn {
            padding:8px 20px;
            background:rgba(255,255,255,0.2);
            color:white;
            border:2px solid white;
            border-radius:6px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.3s;
        }
        .logout-btn:hover {background:white;color:#667eea;}
        .sidebar {
            position:fixed;left:0;top:60px;bottom:0;width:260px;
            background:white;box-shadow:2px 0 10px rgba(0,0,0,0.1);
            overflow-y:auto;z-index:100;
        }
        .sidebar-item {
            padding:15px 20px;color:#4a5568;text-decoration:none;
            display:flex;align-items:center;gap:12px;
            cursor:pointer;transition:all 0.3s;border-left:3px solid transparent;
        }
        .sidebar-item:hover {
            background:#f7fafc;border-left-color:#667eea;color:#667eea;
        }
        .sidebar-item.active {
            background:#edf2f7;border-left-color:#667eea;color:#667eea;font-weight:600;
        }
        .sidebar-item i {width:20px;text-align:center;font-size:18px;}
        .submenu {
            max-height:0;overflow:hidden;transition:max-height 0.3s ease;background:#f7fafc;
        }
        .submenu.open {max-height:300px;}
        .submenu-item {
            padding:12px 20px 12px 52px;color:#718096;text-decoration:none;
            display:flex;align-items:center;gap:10px;cursor:pointer;
            transition:all 0.3s;font-size:14px;
        }
        .submenu-item:hover {background:#edf2f7;color:#667eea;}
        .submenu-item.active {color:#667eea;font-weight:600;}
        .arrow {margin-left:auto;transition:transform 0.3s;}
        .arrow.rotate {transform:rotate(90deg);}
        .main-content {
            margin-left:260px;margin-top:60px;padding:30px;transition:all 0.3s;
            min-height:calc(100vh - 60px);
        }
        .page-title {color:#2d3748;font-size:32px;margin-bottom:30px;}
        .card {
            background:white;padding:30px;border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);margin-bottom:20px;
        }
        .stats-grid {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;margin-bottom:30px;
        }
        .stat-card {
            background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
            padding:25px;border-radius:10px;color:white;
            box-shadow:0 4px 15px rgba(102,126,234,0.3);
        }
        .stat-card i {font-size:32px;margin-bottom:10px;opacity:0.9;}
        .stat-card h3 {font-size:14px;font-weight:500;margin-bottom:8px;opacity:0.9;}
        .stat-card .number {font-size:28px;font-weight:700;}
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-secondary {background:#6c757d;color:white;}
        .btn-secondary:hover {background:#5a6268;}
        .btn-danger {background:#dc3545;color:white;}
        .btn-danger:hover {background:#c82333;}
        .btn-success {background:#28a745;color:white;}
        .btn-success:hover {background:#218838;}
        .btn-warning {background:#ffc107;color:#212529;}
        .btn-warning:hover {background:#e0a800;}
        .btn-info {background:#17a2b8;color:white;}
        .btn-info:hover {background:#138496;}
        .table {width:100%;border-collapse:collapse;margin-top:20px;}
        .table th,.table td {padding:12px;text-align:left;border-bottom:1px solid #e2e8f0;}
        .table th {background:#f7fafc;font-weight:600;color:#4a5568;}
        .table tbody tr:hover {background:#f7fafc;}
        .badge {
            padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;
        }
        .badge-success {background:#d4edda;color:#155724;}
        .badge-warning {background:#fff3cd;color:#856404;}
        .badge-danger {background:#f8d7da;color:#721c24;}
        .badge-info {background:#d1ecf1;color:#0c5460;}
        .form-group {margin-bottom:20px;}
        .form-label {display:block;margin-bottom:8px;font-weight:600;color:#4a5568;}
        .form-control, .form-select {
            width:100%;padding:12px;border:2px solid #e2e8f0;border-radius:6px;
            font-size:14px;transition:border-color 0.3s;background:white;
        }
        .form-control:focus, .form-select:focus {outline:none;border-color:#667eea;box-shadow:0 0 0 3px rgba(102,126,234,0.1);}
        .form-row {display:flex;gap:20px;margin-bottom:20px;}
        .form-col {flex:1;}
        .form-col-2 {flex:2;}
        .form-col-3 {flex:3;}
        .form-section {
            background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;
            border-left:4px solid #667eea;
        }
        .form-section h6 {color:#4a5568;margin-bottom:15px;font-weight:600;}
        .alert {
            padding:15px;border-radius:6px;margin-bottom:20px;
        }
        .alert-success {background:#d4edda;color:#155724;border:1px solid #c3e6cb;}
        .alert-danger {background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;}
        .alert-warning {background:#fff3cd;color:#856404;border:1px solid #ffeaa7;}
        .alert-info {background:#d1ecf1;color:#0c5460;border:1px solid #bee5eb;}
        .payroll-stats {
            display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;margin-bottom:30px;
        }
        .stat-box {
            background:white;padding:20px;border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);text-align:center;
            border-top:4px solid #667eea;
        }
        .stat-box .number {font-size:24px;font-weight:700;color:#2d3748;margin-bottom:5px;}
        .stat-box .label {color:#718096;font-size:14px;}
        @media (max-width: 768px) {
            .sidebar {width:100%;height:auto;position:relative;top:0;}
            .main-content {margin-left:0;margin-top:0;}
            .navbar {position:relative;}
            .form-row {flex-direction:column;}
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <h2><i class="fas fa-money-check-alt"></i> JunexPayroll System</h2>
        <div class="navbar-right">
            @auth
            <span class="user-name"><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
            @endauth
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Dashboard</span>
        </a>
        
        <!-- Employee Information Link -->
        <a href="{{ route('admin.employees.index') }}" 
           class="sidebar-item {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Employee Information</span>
        </a>

        
        <a href="{{ route('admin.corrections.index') }}" class="sidebar-item {{ request()->routeIs('admin.corrections.*') ? 'active' : '' }}">
            <i class="fas fa-stopwatch"></i><span>Attendance Corrections</span>
        </a>
        
        <a href="{{ route('admin.leaves.index') }}" class="sidebar-item {{ request()->routeIs('admin.leaves.*') ? 'active' : '' }}">
            <i class="fas fa-umbrella-beach"></i><span>Leave Requests</span>
        </a>

        <!-- Payroll Links -->
        <div>
            <a href="#" class="sidebar-item" onclick="toggleSubmenu(event)">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payroll</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <div class="submenu">
                <a href="{{ route('admin.payroll.index') }}" class="submenu-item {{ request()->routeIs('admin.payroll.*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice"></i><span>Salary Processing</span>
                </a>
                <a href="{{ route('admin.holidays.index') }}" class="submenu-item {{ request()->routeIs('admin.holidays.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-day"></i><span>Holidays</span>
                </a>
                <a href="{{ route('admin.overtime-rules.index') }}" class="submenu-item {{ request()->routeIs('admin.overtime-rules.*') ? 'active' : '' }}">
                    <i class="fas fa-clock"></i><span>Overtime Rules</span>
                </a>
                <a href="{{ route('admin.tax-tables.index') }}" class="submenu-item {{ request()->routeIs('admin.tax-tables.*') ? 'active' : '' }}">
                    <i class="fas fa-calculator"></i><span>Tax Tables</span>
                </a>

            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div style="background: #48bb78; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: between; align-items: center;">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; color: white; cursor: pointer;">×</button>
            </div>
        @endif

        @if(session('error'))
            <div style="background: #f56565; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: between; align-items: center;">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; color: white; cursor: pointer;">×</button>
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        function toggleSubmenu(event) {
            event.preventDefault();
            const submenu = event.currentTarget.nextElementSibling;
            const arrow = event.currentTarget.querySelector('.arrow');
            
            // Close all other submenus first
            document.querySelectorAll('.submenu').forEach(otherSubmenu => {
                if (otherSubmenu !== submenu) {
                    otherSubmenu.classList.remove('open');
                }
            });
            
            // Reset all other arrows
            document.querySelectorAll('.arrow').forEach(otherArrow => {
                if (otherArrow !== arrow) {
                    otherArrow.classList.remove('rotate');
                }
            });
            
            // Toggle current submenu
            submenu.classList.toggle('open');
            arrow.classList.toggle('rotate');
        }

        // Set active state based on current page
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            
            // Close all submenus by default when page loads
            document.querySelectorAll('.submenu').forEach(submenu => {
                submenu.classList.remove('open');
            });
            document.querySelectorAll('.arrow').forEach(arrow => {
                arrow.classList.remove('rotate');
            });
            
            // Set active state based on current route
            if (currentPath.includes('/employees')) {
                const employeeLink = document.querySelector('a[href="{{ route('admin.employees.index') }}"]');
                if (employeeLink) {
                    employeeLink.classList.add('active');
                }
            } else if (currentPath.includes('/timekeeping')) {
                const timekeepingLink = document.querySelector('a[href="{{ route('admin.timekeeping.index') }}"]');
                if (timekeepingLink) {
                    timekeepingLink.classList.add('active');
                }
            } else if (currentPath.includes('/attendance')) {
                const attendanceLink = document.querySelector('a[href="{{ route('admin.corrections.index') }}"]');
                if (attendanceLink) {
                    attendanceLink.classList.add('active');
                }
            } else if (currentPath.includes('/payroll')) {
                const payrollLink = document.querySelector('a[href="{{ route('admin.payroll.index') }}"]');
                if (payrollLink) {
                    payrollLink.classList.add('active');
                    // Open payroll submenu
                    const payrollSubmenu = document.querySelector('.submenu');
                    const payrollArrow = document.querySelector('.arrow');
                    if (payrollSubmenu && payrollArrow) {
                        payrollSubmenu.classList.add('open');
                        payrollArrow.classList.add('rotate');
                    }
                }
            } else if (currentPath.includes('/leaves')) {
                const leavesLink = document.querySelector('a[href="{{ route('admin.leaves.index') }}"]');
                if (leavesLink) {
                    leavesLink.classList.add('active');
                    // Open payroll submenu
                    const payrollSubmenu = document.querySelector('.submenu');
                    const payrollArrow = document.querySelector('.arrow');
                    if (payrollSubmenu && payrollArrow) {
                        payrollSubmenu.classList.add('open');
                        payrollArrow.classList.add('rotate');
                    }
                }
            } else if (currentPath === '/dashboard' || currentPath === '/') {
                const dashboardLink = document.querySelector('a[href="{{ route('dashboard') }}"]');
                if (dashboardLink) {
                    dashboardLink.classList.add('active');
                }
            }
        });

        // Close submenus when clicking on main content
        document.getElementById('main-content').addEventListener('click', function() {
            document.querySelectorAll('.submenu').forEach(submenu => {
                submenu.classList.remove('open');
            });
            document.querySelectorAll('.arrow').forEach(arrow => {
                arrow.classList.remove('rotate');
            });
        });

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('[style*="background: #48bb78"], [style*="background: #f56565"]');
                alerts.forEach(function(alert) {
                    alert.style.display = 'none';
                });
            }, 5000);
        });
    </script>
</body>
</html>