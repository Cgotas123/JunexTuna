@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 30px;">
        <h1 class="page-title">
            <i class="fas fa-user"></i> Employee Details - {{ $employee->first_name }} {{ $employee->last_name }}
        </h1>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Employee
            </a>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="grid">
        <!-- Personal Information -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-id-card"></i> Personal Information
            </h3>
            <table style="width: 100%;">
                <tr>
                    <td style="width: 40%; font-weight: 600; color: #4a5568;">Employee ID:</td>
                    <td><strong>{{ $employee->employee_id }}</strong></td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Full Name:</td>
                    <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Email:</td>
                    <td>{{ $employee->email }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Phone:</td>
                    <td>{{ $employee->phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Date of Birth:</td>
                    <td>{{ $employee->date_of_birth ? $employee->date_of_birth->format('M d, Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Address:</td>
                    <td>
                        @if($employee->address)
                            {{ $employee->address }}, {{ $employee->city }}, {{ $employee->state }} {{ $employee->zip_code }}
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <!-- Employment Information -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-briefcase"></i> Employment Information
            </h3>
            <table style="width: 100%;">
                <tr>
                    <td style="width: 40%; font-weight: 600; color: #4a5568;">Position:</td>
                    <td>{{ $employee->position }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Department:</td>
                    <td>
                        <span style="background: #667eea; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                            {{ $employee->department }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Employment Type:</td>
                    <td>
                        <span class="btn btn-sm {{ $employee->employment_type == 'full_time' ? 'btn-success' : 'btn-info' }}">
                            {{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Hire Date:</td>
                    <td>{{ $employee->hire_date->format('M d, Y') }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Base Salary:</td>
                    <td><strong>${{ number_format($employee->base_salary, 2) }}</strong></td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Pay Frequency:</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $employee->pay_frequency)) }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600; color: #4a5568;">Status:</td>
                    <td>
                        <span class="btn btn-sm {{ $employee->status == 'active' ? 'btn-success' : 'btn-danger' }}">
                            {{ ucfirst($employee->status) }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Payroll History -->
    <div class="card">
        <h3 style="color: #2d3748; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-money-bill-wave"></i> Recent Payroll History
        </h3>
        
        @if($employee->payrolls->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Payroll Period</th>
                        <th>Pay Date</th>
                        <th>Basic Salary</th>
                        <th>Overtime</th>
                        <th>Bonuses</th>
                        <th>Deductions</th>
                        <th>Tax</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employee->payrolls->take(5) as $payroll)
                    <tr>
                        <td>{{ $payroll->payroll_period }}</td>
                        <td>{{ $payroll->pay_date->format('M d, Y') }}</td>
                        <td>${{ number_format($payroll->basic_salary, 2) }}</td>
                        <td>${{ number_format($payroll->overtime_pay, 2) }}</td>
                        <td>${{ number_format($payroll->bonuses, 2) }}</td>
                        <td>${{ number_format($payroll->deductions, 2) }}</td>
                        <td>${{ number_format($payroll->tax_amount, 2) }}</td>
                        <td><strong>${{ number_format($payroll->net_salary, 2) }}</strong></td>
                        <td>
                            @php
                                $payrollStatusColors = [
                                    'draft' => 'btn-secondary',
                                    'processed' => 'btn-info',
                                    'approved' => 'btn-warning',
                                    'paid' => 'btn-success'
                                ];
                            @endphp
                            <span class="btn btn-sm {{ $payrollStatusColors[$payroll->status] ?? 'btn-secondary' }}">
                                {{ ucfirst($payroll->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="text-align: center; padding: 40px; color: #718096;">
            <i class="fas fa-money-bill-wave fa-3x" style="margin-bottom: 20px; opacity: 0.5;"></i>
            <br>
            No payroll records found for this employee.
        </div>
        @endif
    </div>
</div>

<style>
    .grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection