@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-file-invoice"></i> Payroll Details - {{ $payroll->payroll_period }}</h1>

    <div class="card" style="margin-bottom: 30px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div>
                <strong>Employee:</strong><br>
                {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}
            </div>
            <div>
                <strong>Pay Period:</strong><br>
                {{ $payroll->payroll_period }}
            </div>
            <div>
                <strong>Pay Date:</strong><br>
                {{ \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') }}
            </div>
            <div>
                <strong>Status:</strong><br>
                <span style="padding: 5px 10px; border-radius: 6px; 
                    background: {{ $payroll->status == 'paid' ? '#48bb78' : ($payroll->status == 'approved' ? '#4299e1' : ($payroll->status == 'processed' ? '#ed8936' : '#a0aec0')) }};
                    color: white;">
                    {{ ucfirst($payroll->status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="color:#2d3748;margin-bottom:20px;">Salary Breakdown</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <!-- Earnings -->
            <div>
                <h3 style="color:#2d3748;margin-bottom:15px;">Earnings</h3>
                <table class="table">
                    <tr>
                        <td>Basic Salary:</td>
                        <td class="text-right">₱{{ number_format($payroll->basic_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Overtime Pay:</td>
                        <td class="text-right">₱{{ number_format($payroll->overtime_pay, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Holiday Pay:</td>
                        <td class="text-right">₱{{ number_format($payroll->holiday_pay, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Bonuses:</td>
                        <td class="text-right">₱{{ number_format($payroll->bonuses, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Allowances:</td>
                        <td class="text-right">₱{{ number_format($payroll->allowances, 2) }}</td>
                    </tr>
                    <tr style="border-top: 2px solid #667eea;">
                        <td><strong>Gross Salary:</strong></td>
                        <td class="text-right"><strong>₱{{ number_format($payroll->basic_salary + $payroll->overtime_pay + $payroll->holiday_pay + $payroll->bonuses + $payroll->allowances, 2) }}</strong></td>
                    </tr>
                </table>
            </div>

            <!-- Deductions -->
            <div>
                <h3 style="color:#2d3748;margin-bottom:15px;">Deductions</h3>
                <table class="table">
                    <tr>
                        <td>Tax Deduction:</td>
                        <td class="text-right">₱{{ number_format($payroll->tax_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Other Deductions:</td>
                        <td class="text-right">₱{{ number_format($payroll->deductions, 2) }}</td>
                    </tr>
                    <tr style="border-top: 2px solid #667eea;">
                        <td><strong>Total Deductions:</strong></td>
                        <td class="text-right"><strong>₱{{ number_format($payroll->tax_amount + $payroll->deductions, 2) }}</strong></td>
                    </tr>
                    <tr style="background: #f8f9fa;">
                        <td><strong>Net Salary:</strong></td>
                        <td class="text-right"><strong>₱{{ number_format($payroll->net_salary, 2) }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div style="margin-top: 30px;">
            <h3 style="color:#2d3748;margin-bottom:15px;">Attendance Summary</h3>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; text-align: center;">
                <div class="stat-card">
                    <div class="stat-number">{{ $payroll->days_worked ?? 0 }}</div>
                    <div class="stat-label">Days Worked</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $payroll->days_absent ?? 0 }}</div>
                    <div class="stat-label">Days Absent</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $payroll->late_minutes ?? 0 }}</div>
                    <div class="stat-label">Late Minutes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ number_format($payroll->overtime_pay / ($payroll->employee->base_salary / 160 / 1.5), 1) }}</div>
                    <div class="stat-label">Overtime Hours</div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('payroll.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Payroll
        </a>
        <a href="{{ route('payroll.payslip', $payroll) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print"></i> Generate Payslip
        </a>
    </div>

    <style>
    .stat-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }
    .stat-number {
        font-size: 24px;
        font-weight: bold;
        color: #2d3748;
    }
    .stat-label {
        font-size: 14px;
        color: #718096;
        margin-top: 5px;
    }
    .text-right {
        text-align: right;
    }
    </style>
@endsection