@extends('dashboard')

@section('content')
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
        <h2 style="color:#2d3748;margin-bottom:15px;">Welcome to Payroll System</h2>
        <p style="color:#718096;line-height:1.6;">Use the sidebar to navigate through sections:</p>
        <ul style="color:#718096;margin-top:15px;margin-left:20px;line-height:2;">
            <li><strong>Employee Information:</strong> Manage employee records</li>
            <li><strong>Timekeeping:</strong> Track attendance</li>
            <li><strong>Time Clock:</strong> Manage clock in/out</li>
            <li><strong>Payroll:</strong> Handle salary slips, holidays & leaves</li>
        </ul>
    </div>
@endsection