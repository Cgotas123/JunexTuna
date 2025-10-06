@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="page-title">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </h1>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-users"></i>
            <h3>TOTAL EMPLOYEES</h3>
            <div class="number">
                @php
                    try {
                        echo \App\Models\Employee::count();
                    } catch (Exception $e) {
                        echo '0';
                    }
                @endphp
            </div>
        </div>
        <div class="stat-card">
            <i class="fas fa-money-bill-wave"></i>
            <h3>TOTAL PAYROLL</h3>
            <div class="number">
                @php
                    try {
                        echo '$' . number_format(\App\Models\Payroll::sum('net_salary') ?? 0, 2);
                    } catch (Exception $e) {
                        echo '$0.00';
                    }
                @endphp
            </div>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3>ACTIVE TODAY</h3>
            <div class="number">0</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <h3>PENDING LEAVES</h3>
            <div class="number">0</div>
        </div>
    </div>

    <div class="card">
        <h3>Welcome to Junex Payroll System</h3>
        <p>Use the sidebar to navigate through different modules:</p>
        <ul>
            <li><strong>Employee Information</strong> - Manage employee records</li>
            <li><strong>Timekeeping</strong> - Track employee attendance</li>
            <li><strong>Payroll</strong> - Process salaries and manage leaves</li>
        </ul>
    </div>
</div>
@endsection