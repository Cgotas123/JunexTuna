@extends('admin.layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-list"></i> Payroll Items - {{ $payroll->payroll_period }}</h1>

    <div class="card">
        <h2 style="color:#2d3748;margin-bottom:20px;">Detailed Payroll Breakdown</h2>
        <table class="table table-bordered">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th>Component</th>
                    <th>Amount</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payroll->items as $item)
                <tr>
                    <td colspan="3" style="background: #f8f9fa; font-weight: bold;">
                        Employee: {{ $item->employee->first_name }} {{ $item->employee->last_name }}
                    </td>
                </tr>
                <tr>
                    <td>Basic Salary</td>
                    <td>₱{{ number_format($item->basic_salary, 2) }}</td>
                    <td>Regular monthly salary</td>
                </tr>
                <tr>
                    <td>Overtime Pay</td>
                    <td>₱{{ number_format($item->overtime_pay, 2) }}</td>
                    <td>{{ $item->overtime_hours }} hours overtime</td>
                </tr>
                <tr>
                    <td>Holiday Pay</td>
                    <td>₱{{ number_format($item->holiday_pay, 2) }}</td>
                    <td>Double pay for holidays worked</td>
                </tr>
                <tr>
                    <td>Late Deductions</td>
                    <td>-₱{{ number_format($item->late_deductions, 2) }}</td>
                    <td>Deductions for late arrivals</td>
                </tr>
                <tr>
                    <td>Absent Deductions</td>
                    <td>-₱{{ number_format($item->absent_deductions, 2) }}</td>
                    <td>Deductions for absences</td>
                </tr>
                <tr>
                    <td>Tax Amount</td>
                    <td>-₱{{ number_format($item->tax_amount, 2) }}</td>
                    <td>Government tax deductions</td>
                </tr>
                <tr style="background: #e8f4fd;">
                    <td><strong>Net Salary</strong></td>
                    <td><strong>₱{{ number_format($item->net_salary, 2) }}</strong></td>
                    <td><strong>Final take-home pay</strong></td>
                </tr>
                @if($item->adjustment_notes)
                <tr>
                    <td colspan="3">    
                        <strong>Notes:</strong> {{ $item->adjustment_notes }}
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('payroll.show', $payroll) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Payroll
        </a>
    </div>
@endsection