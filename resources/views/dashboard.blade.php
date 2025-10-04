<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Junex Payroll System - Junex Payroll System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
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
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        .navbar h2 {
            color: white;
            font-size: 24px;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-name {
            color: white;
            font-weight: 500;
        }
        .logout-btn {
            padding: 8px 20px;
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .logout-btn:hover {
            background: white;
            color: #667eea;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 60px;
            bottom: 0;
            width: 260px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar-item {
            padding: 15px 20px;
            color: #4a5568;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .sidebar-item:hover {
            background: #f7fafc;
            border-left-color: #667eea;
            color: #667eea;
        }
        .sidebar-item.active {
            background: #edf2f7;
            border-left-color: #667eea;
            color: #667eea;
            font-weight: 600;
        }
        .sidebar-item i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #f7fafc;
        }
        .submenu.open {
            max-height: 300px;
        }
        .submenu-item {
            padding: 12px 20px 12px 52px;
            color: #718096;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }
        .submenu-item:hover {
            background: #edf2f7;
            color: #667eea;
        }
        .submenu-item.active {
            color: #667eea;
            font-weight: 600;
        }
        .arrow {
            margin-left: auto;
            transition: transform 0.3s;
        }
        .arrow.rotate {
            transform: rotate(90deg);
        }
        .main-content {
            margin-left: 260px;
            margin-top: 60px;
            padding: 30px;
        }
        .page-title {
            color: #2d3748;
            font-size: 32px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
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
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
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
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <h2><i class="fas fa-money-check-alt"></i> JunexPayroll System</h2>
        <div class="navbar-right">
            <span class="user-name"><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-item active">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="#" class="sidebar-item" onclick="navigateTo('employee-info')">
            <i class="fas fa-users"></i>
            <span>Employee Information</span>
        </a>
        
        <a href="#" class="sidebar-item" onclick="navigateTo('timekeeping')">
            <i class="fas fa-clock"></i>
            <span>Timekeeping</span>
        </a>
        
        <a href="#" class="sidebar-item" onclick="navigateTo('time-clock')">
            <i class="fas fa-stopwatch"></i>
            <span>Time Clock</span>
        </a>
        
        <div>
            <a href="#" class="sidebar-item" onclick="toggleSubmenu(event)">
                <i class="fas fa-money-bill-wave"></i>
                <span>Payroll</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <div class="submenu">
                <a href="#" class="submenu-item" onclick="navigateTo('salary-slips')">
                    <i class="fas fa-file-invoice"></i>
                    <span>Salary Slips</span>
                </a>
                <a href="#" class="submenu-item" onclick="navigateTo('holidays')">
                    <i class="fas fa-calendar-day"></i>
                    <span>Holidays</span>
                </a>
                <a href="#" class="submenu-item" onclick="navigateTo('leaves')">
                    <i class="fas fa-umbrella-beach"></i>
                    <span>Leaves</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="page-title">Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>Total Employees</h3>
                <div class="number">248</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-check"></i>
                <h3>Present Today</h3>
                <div class="number">235</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-times"></i>
                <h3>Absent Today</h3>
                <div class="number">13</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>Payroll This Month</h3>
                <div class="number">₱2.4M</div>
            </div>
        </div>

        <div class="card">
            <h2 style="color: #2d3748; margin-bottom: 15px;">Welcome to Payroll System</h2>
            <p style="color: #718096; line-height: 1.6;">
                This is your centralized payroll management dashboard. Use the sidebar to navigate through different sections:
            </p>
            <ul style="color: #718096; margin-top: 15px; margin-left: 20px; line-height: 2;">
                <li><strong>Employee Information:</strong> Manage employee records and details</li>
                <li><strong>Timekeeping:</strong> Track employee attendance and work hours</li>
                <li><strong>Time Clock:</strong> Clock in/out system for employees</li>
                <li><strong>Payroll:</strong> Access salary slips, holidays, and leave management</li>
            </ul>
        </div>
    </div>

    <script>
        function toggleSubmenu(event) {
            event.preventDefault();
            const submenu = event.currentTarget.nextElementSibling;
            const arrow = event.currentTarget.querySelector('.arrow');
            submenu.classList.toggle('open');
            arrow.classList.toggle('rotate');
        }

        function navigateTo(page) {
            event.preventDefault();
            // Remove active class from all items
            document.querySelectorAll('.sidebar-item, .submenu-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to clicked item
            event.currentTarget.classList.add('active');
            
            // Update page title and content based on navigation
            const titles = {
                'employee-info': 'Employee Information',
                'timekeeping': 'Timekeeping',
                'time-clock': 'Time Clock',
                'salary-slips': 'Salary Slips',
                'holidays': 'Holidays',
                'leaves': 'Leave Management'
            };
            
            document.querySelector('.page-title').textContent = titles[page] || 'Dashboard';
            
            // You can add more dynamic content updates here
            console.log('Navigating to:', page);
        }
    </script>
</body>
</html>