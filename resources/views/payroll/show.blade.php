@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-file-invoice"></i> Payroll Details - {{ $payroll->pay_period }}</h1>

    <div class="card" style="margin-bottom: 30px;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div>
                <strong>Pay Period:</strong><br>
                {{ $payroll->pay_period }}
            </div>
            <div>
                <strong>Period:</strong><br>
                {{ $payroll->start_date->format('M d, Y') }} to {{ $payroll->end_date->format('M d, Y') }}
            </div>
            <div>
                <strong>Status:</strong><br>
                <span style="padding: 5px 10px; border-radius: 6px; 
                    background: {{ $payroll->status == 'disbursed' ? '#48bb78' : ($payroll->status == 'authorized' ? '#4299e1' : ($payroll->status == 'computed' ? '#ed8936' : '#a0aec0')) }};
                    color: white;">
                    {{ ucfirst($payroll->status) }}
                </span>
            </div>
            <div>
                <strong>Total Amount:</strong><br>
                ₱{{ number_format($payroll->total_amount, 2) }}
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="color:#2d3748;margin-bottom:20px;">Payroll Items</h2>
        <table class="table table-bordered">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th>Employee</th>
                    <th>Basic Salary</th>
                    <th>Overtime Pay</th>
                    <th>Bonus</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                    <th>Days Worked</th>
                    <th>Overtime Hours</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payroll->items as $item)
                <tr>
                    <td>{{ $item->employee->first_name }} {{ $item->employee->last_name }}</td>
                    <td>₱{{ number_format($item->basic_salary, 2) }}</td>
                    <td>₱{{ number_format($item->overtime_pay, 2) }}</td>
                    <td>₱{{ number_format($item->bonus, 2) }}</td>
                    <td>₱{{ number_format($item->deductions, 2) }}</td>
                    <td><strong>₱{{ number_format($item->net_salary, 2) }}</strong></td>
                    <td>{{ $item->days_worked }}</td>
                    <td>{{ $item->overtime_hours }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('payroll.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Payroll
        </a>
    </div>
@endsection