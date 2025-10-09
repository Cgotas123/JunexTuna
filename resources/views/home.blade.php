@extends('layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-users"></i> Employee Information
    </h1>

    <!-- Statistics Cards -->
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
            <i class="fas fa-user-check"></i>
            <h3>ACTIVE EMPLOYEES</h3>
            <div class="number">
                @php
                    try {
                        echo \App\Models\Employee::where('status', 'active')->count();
                    } catch (Exception $e) {
                        echo '0';
                    }
                @endphp
            </div>
        </div>
        <div class="stat-card">
            <i class="fas fa-money-bill-wave"></i>
            <h3>AVERAGE SALARY</h3>
            <div class="number">
                @php
                    try {
                        echo '$' . number_format(\App\Models\Employee::avg('base_salary') ?? 0, 2);
                    } catch (Exception $e) {
                        echo '$0.00';
                    }
                @endphp
            </div>
        </div>
        <div class="stat-card">
            <i class="fas fa-building"></i>
            <h3>DEPARTMENTS</h3>
            <div class="number">
                @php
                    try {
                        echo \App\Models\Employee::distinct('department')->count('department');
                    } catch (Exception $e) {
                        echo '0';
                    }
                @endphp
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h3 style="color: #2d3748; margin: 0;">Employee List</h3>
            <a href="{{ route('employees.create') }}" class="btn btn-success">
                <i class="fas fa-user-plus"></i> Add New Employee
            </a>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Full Name</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Employment Type</th>
                        <th>Base Salary</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Temporary data for demonstration
                        $employees = [];
                        try {
                            $employees = \App\Models\Employee::paginate(10);
                        } catch (Exception $e) {
                            // If table doesn't exist, show empty state
                        }
                    @endphp
                    
                    @forelse($employees as $employee)
                    <tr>
                        <td><strong>{{ $employee->employee_id }}</strong></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                    {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $employee->first_name }} {{ $employee->last_name }}</strong>
                                    <br>
                                    <small style="color: #718096;">{{ $employee->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->position }}</td>
                        <td>
                            <span style="background: #edf2f7; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                {{ $employee->department }}
                            </span>
                        </td>
                        <td>
                            @php
                                $typeColors = [
                                    'full_time' => 'btn-success',
                                    'part_time' => 'btn-info', 
                                    'contract' => 'btn-warning',
                                    'temporary' => 'btn-secondary'
                                ];
                            @endphp
                            <span class="btn btn-sm {{ $typeColors[$employee->employment_type] ?? 'btn-secondary' }}">
                                {{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}
                            </span>
                        </td>
                        <td>
                            <strong>${{ number_format($employee->base_salary, 2) }}</strong>
                            <br>
                            <small style="color: #718096;">{{ ucfirst($employee->pay_frequency) }}</small>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'active' => 'btn-success',
                                    'inactive' => 'btn-secondary',
                                    'suspended' => 'btn-warning',
                                    'terminated' => 'btn-danger'
                                ];
                            @endphp
                            <span class="btn btn-sm {{ $statusColors[$employee->status] ?? 'btn-secondary' }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to terminate this employee?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #718096;">
                            <i class="fas fa-users fa-3x" style="margin-bottom: 20px; opacity: 0.5;"></i>
                            <br>
                            <p>No employees found. The database might not be set up yet.</p>
                            <p><small>Make sure to run your migrations and seed the database.</small></p>
                            <a href="{{ route('employees.create') }}" class="btn btn-success" style="margin-top: 15px;">
                                <i class="fas fa-user-plus"></i> Add Your First Employee
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($employees) && $employees->hasPages())
        <div style="padding: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: center;">
            {{ $employees->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .table-responsive {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        padding: 15px;
        text-align: left;
    }
    table td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    table tr:hover {
        background-color: #f7fafc;
    }
    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }
    .btn-success { background: #48bb78; color: white; }
    .btn-info { background: #4299e1; color: white; }
    .btn-warning { background: #ed8936; color: white; }
    .btn-danger { background: #f56565; color: white; }
    .btn-secondary { background: #a0aec0; color: white; }
</style>
@endsection