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
        .btn-success {background:#48bb78;color:white;}
        .btn-info {background:#4299e1;color:white;}
        .btn-warning {background:#ed8936;color:white;}
        .btn-danger {background:#f56565;color:white;}
        .btn-secondary {background:#a0aec0;color:white;}
        .btn-sm {padding:6px 12px;font-size:12px;}
        table {width:100%;border-collapse:collapse;}
        table th, table td {padding:12px;text-align:left;border-bottom:1px solid #e2e8f0;}
        table th {background:#667eea;color:white;font-weight:600;}
        .form-control {
            width:100%;
            padding:10px;
            border:1px solid #cbd5e0;
            border-radius:6px;
            font-size:14px;
        }
        .form-control:focus {
            outline:none;
            border-color:#667eea;
            box-shadow:0 0 0 3px rgba(102,126,234,0.1);
        }
        .grid {
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:20px;
        }
        @media (max-width:768px){
            .sidebar{transform:translateX(-100%);}
            .main-content{margin-left:0;}
            .grid{grid-template-columns:1fr;}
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
        <a href="{{ route('employees.index') }}" 
           class="sidebar-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Employee Information</span>
        </a>

        <!-- Timekeeping Links -->
        <a href="{{ route('timekeeping.index') }}" class="sidebar-item {{ request()->routeIs('timekeeping.*') ? 'active' : '' }}">
            <i class="fas fa-clock"></i><span>Timekeeping</span>
        </a>
        
        <a href="{{ route('attendance.corrections') }}" class="sidebar-item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
            <i class="fas fa-stopwatch"></i><span>Attendance Corrections</span>
        </a>

        <!-- Payroll Links -->
        <div>
            <a href="#" class="sidebar-item" onclick="toggleSubmenu(event)">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payroll</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <div class="submenu">
                <a href="{{ route('payroll.index') }}" class="submenu-item {{ request()->routeIs('payroll.index') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice"></i><span>Salary Processing</span>
                </a>
                <a href="{{ route('leaves.index') }}" class="submenu-item {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                    <i class="fas fa-umbrella-beach"></i><span>Leave Management</span>
                </a>
                <a href="{{ route('holidays.index') }}" class="submenu-item {{ request()->routeIs('holidays.*') ? 'active' : '' }}">
    <i class="fas fa-calendar-day"></i><span>Holidays</span>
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
                const employeeLink = document.querySelector('a[href="{{ route('employees.index') }}"]');
                if (employeeLink) {
                    employeeLink.classList.add('active');
                }
            } else if (currentPath.includes('/timekeeping')) {
                const timekeepingLink = document.querySelector('a[href="{{ route('timekeeping.index') }}"]');
                if (timekeepingLink) {
                    timekeepingLink.classList.add('active');
                }
            } else if (currentPath.includes('/attendance')) {
                const attendanceLink = document.querySelector('a[href="{{ route('attendance.corrections') }}"]');
                if (attendanceLink) {
                    attendanceLink.classList.add('active');
                }
            } else if (currentPath.includes('/payroll')) {
                const payrollLink = document.querySelector('a[href="{{ route('payroll.index') }}"]');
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
                const leavesLink = document.querySelector('a[href="{{ route('leaves.index') }}"]');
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