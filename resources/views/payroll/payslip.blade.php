<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $payroll->employee->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #fff;
        }
        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 25px;
            background: white;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        .company-address {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }
        .payslip-title {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin: 10px 0;
        }
        .employee-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-section {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .info-section h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .earnings-deductions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .section {
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }
        .section-header {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            font-weight: bold;
            text-align: center;
        }
        .section-body {
            padding: 15px;
        }
        .amount-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #eee;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #333;
        }
        .net-pay {
            background-color: #f8f9fa;
            border: 2px solid #2c3e50;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            margin-top: 20px;
        }
        .net-pay-amount {
            font-size: 24px;
            font-weight: bold;
            color: #27ae60;
            margin: 10px 0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            font-size: 11px;
            color: #666;
        }
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 40px;
        }
        .signature-line {
            border-top: 1px solid #333;
            text-align: center;
            padding-top: 5px;
            font-size: 11px;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .payslip-container {
                border: none;
                padding: 0;
                box-shadow: none;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="payslip-container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">JUNEX TUNA CORPORATION</div>
            <div class="company-address">General Santos City, Philippines</div>
            <div class="payslip-title">EMPLOYEE PAYSLIP</div>
            <div>Pay Period: {{ $payroll->payroll_period ?? 'Period not specified' }}</div>
        </div>

        <!-- Employee Information -->
        <div class="employee-info">
            <div class="info-section">
                <h3>EMPLOYEE INFORMATION</h3>
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span>{{ $payroll->employee->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Employee ID:</span>
                    <span>{{ $payroll->employee->employee_id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Position:</span>
                    <span>{{ $payroll->employee->position }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Department:</span>
                    <span>{{ $payroll->employee->department }}</span>
                </div>
            </div>

            <div class="info-section">
                <h3>PAYROLL INFORMATION</h3>
                <div class="info-row">
                    <span class="info-label">Payslip No:</span>
                    <span>PS-{{ $payroll->id }}-{{ date('Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Pay Date:</span>
                    <span>
                        @if($payroll->pay_date)
                            {{ \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') }}
                        @else
                            Not set
                        @endif
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span>Bank Transfer</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span style="color: {{ $payroll->status == 'paid' ? 'green' : 'orange' }}; font-weight: bold;">
                        {{ strtoupper($payroll->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Earnings & Deductions -->
        <div class="earnings-deductions">
            <!-- Earnings -->
            <div class="section">
                <div class="section-header">EARNINGS</div>
                <div class="section-body">
                    <div class="amount-row">
                        <span>Basic Salary</span>
                        <span>₱{{ number_format($payroll->basic_salary, 2) }}</span>
                    </div>
                    <div class="amount-row">
                        <span>Overtime Pay</span>
                        <span>₱{{ number_format($payroll->overtime_pay, 2) }}</span>
                    </div>
                    <div class="amount-row">
                        <span>Holiday Pay</span>
                        <span>₱{{ number_format($payroll->holiday_pay, 2) }}</span>
                    </div>
                    <div class="amount-row">
                        <span>Bonuses</span>
                        <span>₱{{ number_format($payroll->bonuses, 2) }}</span>
                    </div>
                    <div class="amount-row">
                        <span>Allowances</span>
                        <span>₱{{ number_format($payroll->allowances, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span>Total Earnings</span>
                        <span>₱{{ number_format($payroll->basic_salary + $payroll->overtime_pay + $payroll->holiday_pay + $payroll->bonuses + $payroll->allowances, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Deductions -->
            <div class="section">
                <div class="section-header">DEDUCTIONS</div>
                <div class="section-body">
                    <div class="amount-row">
                        <span>Tax</span>
                        <span>₱{{ number_format($payroll->tax_amount, 2) }}</span>
                    </div>
                    <div class="amount-row">
                        <span>Other Deductions</span>
                        <span>₱{{ number_format($payroll->deductions, 2) }}</span>
                    </div>
                    <div class="total-row">
                        <span>Total Deductions</span>
                        <span>₱{{ number_format($payroll->tax_amount + $payroll->deductions, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Net Pay -->
        <div class="net-pay">
            <div style="font-size: 16px; font-weight: bold;">NET PAY</div>
            <div class="net-pay-amount">₱{{ number_format($payroll->net_salary, 2) }}</div>
        </div>

        <!-- Summary -->
        <div style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
            <h4 style="margin: 0 0 10px 0; text-align: center;">SUMMARY</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div>
                    <strong>Days Worked:</strong> {{ $payroll->days_worked ?? 0 }}<br>
                    <strong>Days Absent:</strong> {{ $payroll->days_absent ?? 0 }}<br>
                    <strong>Late Minutes:</strong> {{ $payroll->late_minutes ?? 0 }}
                </div>
                <div>
                    <strong>Status:</strong> {{ ucfirst($payroll->status) }}<br>
                    <strong>Payroll Period:</strong> {{ $payroll->payroll_period }}
                </div>
            </div>
        </div>

        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-line">
                _________________________<br>
                Employee's Signature
            </div>
            <div class="signature-line">
                _________________________<br>
                Authorized Signatory
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is a computer-generated payslip. No signature is required.</p>
            <p>Generated on: {{ now()->format('M d, Y h:i A') }}</p>
            <p>For inquiries, please contact HR Department.</p>
        </div>

        <!-- Print Button -->
        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" class="btn btn-primary">Print Payslip</button>
            <button onclick="window.close()" class="btn btn-secondary">Close</button>
        </div>
    </div>

    <script>
        // Auto-print if needed
        @if(request('autoprint'))
        window.onload = function() {
            window.print();
        }
        @endif
    </script>
</body>
</html>