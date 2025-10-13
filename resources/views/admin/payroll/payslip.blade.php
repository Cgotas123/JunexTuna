<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .company-name {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .company-subtitle {
            font-size: 14px;
            opacity: 0.9;
        }
        .payslip-title {
            font-size: 24px;
            margin-top: 20px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .employee-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-section h4 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .info-label {
            font-weight: 600;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .payroll-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .earnings, .deductions {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        .earnings h4 {
            color: #28a745;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .deductions h4 {
            color: #dc3545;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .pay-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .pay-item:last-child {
            border-bottom: none;
        }
        .pay-item.total {
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid #333;
        }
        .net-pay {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            color: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
        }
        .net-pay h3 {
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        .net-pay-amount {
            font-size: 36px;
            font-weight: bold;
            margin: 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .signature-box {
            text-align: center;
        }
        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 5px;
            height: 40px;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .payslip-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="payslip-container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">JUNEX TUNA CORPORATION</div>
            <div class="company-subtitle">Employee Payslip</div>
            <div class="payslip-title">PAYSLIP</div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Employee Information -->
            <div class="employee-info">
                <div class="info-section">
                    <h4>Employee Information</h4>
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Employee ID:</span>
                        <span class="info-value">{{ $payroll->employee->employee_id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Position:</span>
                        <span class="info-value">{{ $payroll->employee->position }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Department:</span>
                        <span class="info-value">{{ $payroll->employee->department }}</span>
                    </div>
                </div>
                <div class="info-section">
                    <h4>Payroll Information</h4>
                    <div class="info-item">
                        <span class="info-label">Pay Period:</span>
                        <span class="info-value">{{ $payroll->payroll_period }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Pay Date:</span>
                        <span class="info-value">{{ $payroll->pay_date ? \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') : 'Not set' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Working Days:</span>
                        <span class="info-value">{{ $payroll->working_days }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Pay Frequency:</span>
                        <span class="info-value">{{ ucfirst($payroll->employee->pay_frequency) }}</span>
                    </div>
                </div>
            </div>

            <!-- Payroll Details -->
            <div class="payroll-details">
                <!-- Earnings -->
                <div class="earnings">
                    <h4><i class="fas fa-plus-circle"></i> EARNINGS</h4>
                    <div class="pay-item">
                        <span>Basic Salary</span>
                        <span>₱{{ number_format($payroll->basic_salary, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Overtime Pay ({{ $payroll->overtime_hours }} hrs)</span>
                        <span>₱{{ number_format($payroll->overtime_pay, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Holiday Pay</span>
                        <span>₱{{ number_format($payroll->holiday_pay, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Bonus</span>
                        <span>₱{{ number_format($payroll->bonus, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Allowances</span>
                        <span>₱{{ number_format($payroll->allowances, 2) }}</span>
                    </div>
                    <div class="pay-item total">
                        <span>TOTAL EARNINGS</span>
                        <span>₱{{ number_format($payroll->gross_salary, 2) }}</span>
                    </div>
                </div>

                <!-- Deductions -->
                <div class="deductions">
                    <h4><i class="fas fa-minus-circle"></i> DEDUCTIONS</h4>
                    <div class="pay-item">
                        <span>SSS Contribution</span>
                        <span>₱{{ number_format($payroll->sss_contribution, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>PhilHealth Contribution</span>
                        <span>₱{{ number_format($payroll->philhealth_contribution, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Pag-IBIG Contribution</span>
                        <span>₱{{ number_format($payroll->pagibig_contribution, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Withholding Tax</span>
                        <span>₱{{ number_format($payroll->withholding_tax, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Late Deductions ({{ $payroll->late_minutes }} min)</span>
                        <span>₱{{ number_format($payroll->late_deductions, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Absent Deductions</span>
                        <span>₱{{ number_format($payroll->absent_deductions, 2) }}</span>
                    </div>
                    <div class="pay-item">
                        <span>Other Deductions</span>
                        <span>₱{{ number_format($payroll->other_deductions, 2) }}</span>
                    </div>
                    <div class="pay-item total">
                        <span>TOTAL DEDUCTIONS</span>
                        <span>₱{{ number_format($payroll->total_deductions, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Net Pay -->
            <div class="net-pay">
                <h3>NET PAY</h3>
                <p class="net-pay-amount">₱{{ number_format($payroll->net_pay, 2) }}</p>
                <small>Take home amount after all deductions</small>
            </div>

            <!-- Signatures -->
            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div><strong>Employee Signature</strong></div>
                    <div>{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div><strong>HR Manager Signature</strong></div>
                    <div>Authorized Personnel</div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>JUNEX TUNA CORPORATION</strong></p>
            <p>This payslip is computer generated and does not require a signature.</p>
            <p>Generated on {{ now()->format('M d, Y h:i A') }}</p>
        </div>
    </div>

    <script>
        // Auto-print when page loads
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>