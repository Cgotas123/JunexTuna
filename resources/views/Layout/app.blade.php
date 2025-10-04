<div class="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-home"></i> Dashboard
    </a>
    
    <a href="{{ route('employees.index') }}" class="sidebar-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
        <i class="fas fa-users"></i> Employee Information
    </a>
    
    <a href="#" class="sidebar-item"><i class="fas fa-clock"></i> Timekeeping</a>
    <a href="#" class="sidebar-item"><i class="fas fa-stopwatch"></i> Time Clock</a>

    <div>
        <a href="#" class="sidebar-item" onclick="toggleSubmenu(event)">
            <i class="fas fa-money-bill-wave"></i>
            Payroll
            <i class="fas fa-chevron-right arrow"></i>
        </a>
        <div class="submenu">
            <a href="#" class="submenu-item"><i class="fas fa-file-invoice"></i> Salary Slips</a>
            <a href="#" class="submenu-item"><i class="fas fa-calendar-day"></i> Holidays</a>
            <a href="#" class="submenu-item"><i class="fas fa-umbrella-beach"></i> Leaves</a>
        </div>
    </div>
</div>
