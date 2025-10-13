<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .payslip-title {
            font-size: 16px;
            font-weight: bold;
            color: #666;
        }
        .employee-info {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .employee-left, .employee-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .info-row {
            margin-bottom: 8px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        .earnings-deductions {
            display: table;
            width: 100%;
            margin-top: 20px;
        }
        .earnings, .deductions {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .earnings {
            margin-right: 4%;
        }
        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ccc;
        }
        .item-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .item-name {
            display: table-cell;
            width: 70%;
        }
        .item-amount {
            display: table-cell;
            width: 30%;
            text-align: right;
        }
        .total-row {
            border-top: 1px solid #333;
            margin-top: 10px;
            padding-top: 5px;
            font-weight: bold;
        }
        .net-pay {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            border: 2px solid #333;
            background-color: #f9f9f9;
        }
        .net-pay-label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .net-pay-amount {
            font-size: 18px;
            font-weight: bold;
            color: #2c5aa0;
        }
        .bonuses-section {
            margin-top: 15px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">JunexTuna Payroll System</div>
        <div class="payslip-title">PAYSLIP</div>
    </div>

    <div class="employee-info">
        <div class="employee-left">
            <div class="info-row">
                <span class="label">Employee ID:</span>
                {{ $payroll->employee->employee_id }}
            </div>
            <div class="info-row">
                <span class="label">Employee Name:</span>
                {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}
            </div>
            <div class="info-row">
                <span class="label">Position:</span>
                {{ $payroll->employee->position }}
            </div>
            <div class="info-row">
                <span class="label">Department:</span>
                {{ $payroll->employee->department }}
            </div>
        </div>
        <div class="employee-right">
            <div class="info-row">
                <span class="label">Pay Period:</span>
                {{ $payroll->payroll_period }}
            </div>
            <div class="info-row">
                <span class="label">Pay Date:</span>
                {{ $payroll->pay_date ? \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') : 'Not set' }}
            </div>
            <div class="info-row">
                <span class="label">Days Worked:</span>
                {{ $payroll->days_worked }}
            </div>
            <div class="info-row">
                <span class="label">Overtime Hours:</span>
                {{ number_format($payroll->overtime_hours, 2) }}
            </div>
        </div>
    </div>

    <div class="earnings-deductions">
        <div class="earnings">
            <div class="section-title">EARNINGS</div>
            
            <div class="item-row">
                <div class="item-name">Basic Salary</div>
                <div class="item-amount">₱{{ number_format($payroll->basic_salary, 2) }}</div>
            </div>
            
            @if($payroll->overtime_pay > 0)
            <div class="item-row">
                <div class="item-name">Overtime Pay</div>
                <div class="item-amount">₱{{ number_format($payroll->overtime_pay, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->holiday_pay > 0)
            <div class="item-row">
                <div class="item-name">Holiday Pay</div>
                <div class="item-amount">₱{{ number_format($payroll->holiday_pay, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->bonuses > 0)
            <div class="item-row">
                <div class="item-name">Bonuses</div>
                <div class="item-amount">₱{{ number_format($payroll->bonuses, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->allowances > 0)
            <div class="item-row">
                <div class="item-name">Allowances</div>
                <div class="item-amount">₱{{ number_format($payroll->allowances, 2) }}</div>
            </div>
            @endif
            
            <div class="item-row total-row">
                <div class="item-name">GROSS PAY</div>
                <div class="item-amount">₱{{ number_format($payroll->gross_salary + $payroll->allowances, 2) }}</div>
            </div>
        </div>

        <div class="deductions">
            <div class="section-title">DEDUCTIONS</div>
            
            @if($payroll->tax_amount > 0)
            <div class="item-row">
                <div class="item-name">Withholding Tax</div>
                <div class="item-amount">₱{{ number_format($payroll->tax_amount, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->sss_contribution > 0)
            <div class="item-row">
                <div class="item-name">SSS Contribution</div>
                <div class="item-amount">₱{{ number_format($payroll->sss_contribution, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->philhealth_contribution > 0)
            <div class="item-row">
                <div class="item-name">PhilHealth</div>
                <div class="item-amount">₱{{ number_format($payroll->philhealth_contribution, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->pagibig_contribution > 0)
            <div class="item-row">
                <div class="item-name">Pag-IBIG</div>
                <div class="item-amount">₱{{ number_format($payroll->pagibig_contribution, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->late_deductions > 0)
            <div class="item-row">
                <div class="item-name">Late Deductions</div>
                <div class="item-amount">₱{{ number_format($payroll->late_deductions, 2) }}</div>
            </div>
            @endif
            
            @if($payroll->absent_deductions > 0)
            <div class="item-row">
                <div class="item-name">Absent Deductions</div>
                <div class="item-amount">₱{{ number_format($payroll->absent_deductions, 2) }}</div>
            </div>
            @endif
            
            <div class="item-row total-row">
                <div class="item-name">TOTAL DEDUCTIONS</div>
                <div class="item-amount">₱{{ number_format($payroll->total_deductions, 2) }}</div>
            </div>
        </div>
    </div>

    @if($payroll->bonuses->count() > 0)
    <div class="bonuses-section">
        <div class="section-title">BONUS/ALLOWANCE BREAKDOWN</div>
        @foreach($payroll->bonuses as $bonus)
        <div class="item-row">
            <div class="item-name">
                {{ $bonus->bonus_type_name }}
                @if($bonus->description)
                    <br><small style="color: #666;">{{ $bonus->description }}</small>
                @endif
            </div>
            <div class="item-amount">₱{{ number_format($bonus->amount, 2) }}</div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="net-pay">
        <div class="net-pay-label">NET PAY</div>
        <div class="net-pay-amount">₱{{ number_format($payroll->net_salary, 2) }}</div>
    </div>

    <div class="footer">
        <p>This is a computer-generated payslip. No signature required.</p>
        <p>Generated on {{ now()->format('M d, Y h:i A') }}</p>
    </div>
</body>
</html>
