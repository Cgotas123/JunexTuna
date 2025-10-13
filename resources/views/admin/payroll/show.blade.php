<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Details - {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            padding-left: 25px;
        }
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            border-left: 4px solid #fff;
        }
        .main-content {
            padding: 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .detail-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .earnings-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .deductions-section {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .net-pay-section {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            color: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .item-row:last-child {
            border-bottom: none;
        }
        .badge {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="p-3 text-center">
                    <h4 class="text-white mb-1">Junex Tuna</h4>
                    <p class="text-white-50 mb-0">Admin Portal</p>
                </div>
                <nav class="nav flex-column mt-4">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="{{ route('admin.employees.index') }}">
                        <i class="fas fa-users me-2"></i>Employees
                    </a>
                    <a class="nav-link" href="{{ route('admin.timekeeping.index') }}">
                        <i class="fas fa-clock me-2"></i>Timekeeping
                    </a>
                    <a class="nav-link" href="{{ route('admin.corrections.index') }}">
                        <i class="fas fa-edit me-2"></i>Corrections
                    </a>
                    <a class="nav-link" href="{{ route('admin.leaves.index') }}">
                        <i class="fas fa-calendar-alt me-2"></i>Leave Management
                    </a>
                    <a class="nav-link active" href="{{ route('admin.payroll.index') }}">
                        <i class="fas fa-money-bill me-2"></i>Payroll
                    </a>
                    <a class="nav-link" href="{{ route('admin.holidays.index') }}">
                        <i class="fas fa-calendar-day me-2"></i>Holidays
                    </a>
                    <div class="mt-4 p-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
            </div>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                        <h1><i class="fas fa-money-bill me-2"></i>Payroll Details</h1>
                        <p class="text-muted mb-0">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</p>
            </div>
                    <div class="text-end">
                        @if($payroll->status == 'pending')
                            <span class="badge bg-warning fs-6">Pending</span>
                        @elseif($payroll->status == 'authorized')
                            <span class="badge bg-success fs-6">Authorized</span>
                        @else
                            <span class="badge bg-secondary fs-6">Disbursed</span>
                        @endif
                        <div class="text-muted small mt-1">
                            {{ $payroll->created_at->format('M d, Y h:i A') }}
            </div>
        </div>
    </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Employee Information -->
                <div class="detail-card">
                    <h5 class="mb-3"><i class="fas fa-user me-2"></i>Employee Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</p>
                            <p><strong>Employee ID:</strong> {{ $payroll->employee->employee_id }}</p>
                            <p><strong>Position:</strong> {{ $payroll->employee->position }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Department:</strong> {{ $payroll->employee->department }}</p>
                            <p><strong>Employment Type:</strong> {{ ucfirst($payroll->employee->employment_type) }}</p>
                            <p><strong>Pay Frequency:</strong> {{ ucfirst($payroll->employee->pay_frequency) }}</p>
                        </div>
                    </div>
            </div>

                <!-- Payroll Period Information -->
                <div class="detail-card">
                    <h5 class="mb-3"><i class="fas fa-calendar me-2"></i>Payroll Period</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Period:</strong> {{ $payroll->payroll_period }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Pay Date:</strong> {{ $payroll->pay_date ? \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') : 'Not set' }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Working Days:</strong> {{ $payroll->working_days }}</p>
                        </div>
            </div>
        </div>

                <!-- Earnings -->
                <div class="earnings-section">
                    <h5 class="mb-3"><i class="fas fa-plus-circle me-2"></i>Earnings</h5>
                    <div class="item-row">
                        <span>Basic Salary</span>
                        <span class="fw-bold">₱{{ number_format($payroll->basic_salary, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Overtime Pay ({{ $payroll->overtime_hours }} hours)</span>
                        <span class="fw-bold">₱{{ number_format($payroll->overtime_pay, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Holiday Pay</span>
                        <span class="fw-bold">₱{{ number_format($payroll->holiday_pay, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Bonuses</span>
                        <span class="fw-bold">₱{{ number_format($payroll->bonuses, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Allowances</span>
                        <span class="fw-bold">₱{{ number_format($payroll->allowances, 2) }}</span>
                    </div>
                    <hr style="border-color: rgba(255,255,255,0.3);">
                    <div class="item-row">
                        <span class="fw-bold fs-5">Total Earnings</span>
                        <span class="fw-bold fs-5">₱{{ number_format($payroll->gross_salary, 2) }}</span>
                    </div>
                </div>

                <!-- Deductions -->
                <div class="deductions-section">
                    <h5 class="mb-3"><i class="fas fa-minus-circle me-2"></i>Deductions</h5>
                    <div class="item-row">
                        <span>SSS Contribution</span>
                        <span class="fw-bold">₱{{ number_format($payroll->sss_contribution, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>PhilHealth Contribution</span>
                        <span class="fw-bold">₱{{ number_format($payroll->philhealth_contribution, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Pag-IBIG Contribution</span>
                        <span class="fw-bold">₱{{ number_format($payroll->pagibig_contribution, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Withholding Tax</span>
                        <span class="fw-bold">₱{{ number_format($payroll->tax_amount, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Late Deductions ({{ $payroll->late_minutes }} minutes)</span>
                        <span class="fw-bold">₱{{ number_format($payroll->late_deductions, 2) }}</span>
                    </div>
                    <div class="item-row">
                        <span>Absent Deductions</span>
                        <span class="fw-bold">₱{{ number_format($payroll->absent_deductions, 2) }}</span>
                    </div>
                    <hr style="border-color: rgba(255,255,255,0.3);">
                    <div class="item-row">
                        <span class="fw-bold fs-5">Total Deductions</span>
                        <span class="fw-bold fs-5">₱{{ number_format($payroll->total_deductions, 2) }}</span>
                    </div>
                </div>

                <!-- Bonus Management -->
                @if(($payroll->bonuses && $payroll->bonuses->count() > 0) || $payroll->status == 'pending')
                <div class="detail-card">
                    <h5 class="mb-3"><i class="fas fa-gift me-2"></i>Bonus & Allowance Management</h5>
                    
                    @if($payroll->bonuses && $payroll->bonuses->count() > 0)
                    <div class="table-responsive mb-3">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Taxable</th>
                                    <th>Date</th>
                                    @if($payroll->status == 'pending')
                                    <th>Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payroll->bonuses as $bonus)
                                <tr>
                                    <td><span class="badge bg-info">{{ $bonus->bonus_type_name }}</span></td>
                                    <td>{{ $bonus->description ?: '-' }}</td>
                                    <td>₱{{ number_format($bonus->amount, 2) }}</td>
                                    <td>
                                        @if($bonus->is_taxable)
                                            <span class="badge bg-warning">Taxable</span>
                                        @else
                                            <span class="badge bg-success">Non-taxable</span>
                                        @endif
                                    </td>
                                    <td>{{ $bonus->applied_date->format('M d, Y') }}</td>
                                    @if($payroll->status == 'pending')
                                    <td>
                                        <form action="{{ route('admin.payroll.bonus.remove', $bonus) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this bonus?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    @if($payroll->status == 'pending')
                    <form action="{{ route('admin.payroll.bonus.add', $payroll) }}" method="POST" class="border-top pt-3">
                        @csrf
                        <h6 class="mb-3">Add New Bonus/Allowance</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <select name="bonus_type" class="form-select form-select-sm" required>
                                    <option value="">Select Type</option>
                                    @foreach(\App\Models\PayrollBonus::getBonusTypes() as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="amount" class="form-control form-control-sm" placeholder="Amount" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="description" class="form-control form-control-sm" placeholder="Description (optional)">
                            </div>
                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_taxable" value="1" checked>
                                    <label class="form-check-label">Taxable</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </form>
                    @endif
                </div>
                @endif

                <!-- Net Pay -->
                <div class="net-pay-section">
                    <h4 class="mb-2">Net Pay</h4>
                    <h2 class="fw-bold mb-0">₱{{ number_format($payroll->net_salary, 2) }}</h2>
                    <small class="opacity-75">Take home amount after all deductions</small>
                </div>

                <!-- Action Buttons -->
                <div class="detail-card">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.payroll.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Payroll
                        </a>
                        <a href="{{ route('admin.payroll.payslip', $payroll) }}" class="btn btn-success" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Generate Payslip
                        </a>
                        
                        @if($payroll->status == 'pending')
                            <form action="{{ route('admin.payroll.authorize', $payroll) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-warning"
                                        onclick="return confirm('Are you sure you want to authorize this payroll?')">
                                    <i class="fas fa-check me-2"></i>Authorize Payroll
                                </button>
                            </form>
                        @endif
                        
                        @if($payroll->status == 'authorized')
                            <form action="{{ route('admin.payroll.disburse', $payroll) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-info"
                                        onclick="return confirm('Are you sure you want to mark this payroll as disbursed?')">
                                    <i class="fas fa-money-bill me-2"></i>Mark Disbursed
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.payroll.destroy', $payroll) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this payroll?')">
                                <i class="fas fa-trash me-2"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>