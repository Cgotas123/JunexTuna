@extends('admin.layout.app')

@section('title', 'Payroll Management')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-money-check-alt"></i> Payroll Management
</div>

<!-- Stats Cards -->
<div class="payroll-stats">
    <div class="stat-box">
        <div class="number">{{ $stats['total_payrolls'] }}</div>
        <div class="label">Total Payrolls</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $stats['pending'] }}</div>
        <div class="label">Pending</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $stats['authorized'] }}</div>
        <div class="label">Authorized</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $stats['disbursed'] }}</div>
        <div class="label">Disbursed</div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
</div>
@endif

                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <h3 class="text-primary">{{ $stats['total_payrolls'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Total Payrolls</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <h3 class="text-warning">{{ $stats['pending'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Pending</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <h3 class="text-success">{{ $stats['authorized'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Authorized</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card text-center">
                            <h3 class="text-info">{{ $stats['disbursed'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Disbursed</p>
                        </div>
                    </div>
                </div>

                <!-- Process New Payroll Form -->
                <div class="card">
                    <h5><i class="fas fa-plus-circle"></i> Process New Payroll</h5>
                    
                    <form action="{{ route('admin.payroll.process') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="payroll_period" class="form-label">Payroll Period <span class="text-danger">*</span></label>
                                    <select name="payroll_period" id="payroll_period" class="form-select" required>
                                        <option value="">-- Select Period --</option>
                                        <option value="{{ now()->format('Y-m-01') }} to {{ now()->format('Y-m-15') }}">First Half of {{ now()->format('F Y') }}</option>
                                        <option value="{{ now()->format('Y-m-16') }} to {{ now()->endOfMonth()->format('Y-m-d') }}">Second Half of {{ now()->format('F Y') }}</option>
                                        <option value="{{ now()->subMonth()->format('Y-m-01') }} to {{ now()->subMonth()->endOfMonth()->format('Y-m-d') }}">Full {{ now()->subMonth()->format('F Y') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="pay_date" class="form-label">Pay Date <span class="text-danger">*</span></label>
                                    <input type="date" name="pay_date" id="pay_date" class="form-control" value="{{ now()->addDays(7)->format('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-calculator me-2"></i>Process Payroll
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Batch Bonuses & Allowances Section -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">Batch Bonuses & Allowances (Optional)</h6>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="batch_bonus_type" class="form-label">Batch Bonus Type</label>
                                    <select name="batch_bonus_type" id="batch_bonus_type" class="form-select">
                                        <option value="">-- No Batch Bonus --</option>
                                        <option value="performance">Performance Bonus</option>
                                        <option value="holiday">Holiday Bonus</option>
                                        <option value="13th_month">13th Month Pay</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="batch_bonus_amount" class="form-label">Batch Bonus Amount</label>
                                    <input type="number" name="batch_bonus_amount" id="batch_bonus_amount" class="form-control" step="0.01" min="0" placeholder="0.00">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="batch_allowance_type" class="form-label">Batch Allowance Type</label>
                                    <select name="batch_allowance_type" id="batch_allowance_type" class="form-select">
                                        <option value="">-- No Batch Allowance --</option>
                                        <option value="allowance">General Allowance</option>
                                        <option value="transportation">Transportation</option>
                                        <option value="meal">Meal Allowance</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="batch_allowance_amount" class="form-label">Batch Allowance Amount</label>
                                    <input type="number" name="batch_allowance_amount" id="batch_allowance_amount" class="form-control" step="0.01" min="0" placeholder="0.00">
                                </div>
                            </div>
                        </div>
        </form>
                </div>

<!-- Payroll Records -->
<div class="card">
    <h5><i class="fas fa-list"></i> Payroll Records</h5>
    
    @forelse($payrolls as $payroll)
    <div style="background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:15px;border-left:4px solid 
        @if($payroll->status == 'pending') #ffc107
        @elseif($payroll->status == 'authorized') #28a745
        @else #6c757d @endif;">
        
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;">
            <div>
                <h6 style="margin:0 0 5px 0;color:#2d3748;">{{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</h6>
                <small style="color:#718096;">{{ $payroll->employee->employee_id }} - {{ $payroll->employee->position }}</small>
            </div>
            <div style="text-align:right;">
                <span class="badge badge-@if($payroll->status == 'pending')warning @elseif($payroll->status == 'authorized')success @else info @endif">
                    {{ ucfirst($payroll->status) }}
                </span>
                <div style="color:#718096;font-size:12px;margin-top:5px;">
                    {{ $payroll->created_at->format('M d, Y') }}
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:15px;margin-bottom:15px;">
            <div style="background:white;padding:15px;border-radius:6px;text-align:center;">
                <div style="color:#667eea;font-weight:bold;font-size:18px;">₱{{ number_format($payroll->basic_salary, 2) }}</div>
                <small style="color:#718096;">Basic Salary</small>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;text-align:center;">
                <div style="color:#28a745;font-weight:bold;font-size:18px;">₱{{ number_format($payroll->overtime_pay, 2) }}</div>
                <small style="color:#718096;">Overtime Pay</small>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;text-align:center;">
                <div style="color:#17a2b8;font-weight:bold;font-size:18px;">₱{{ number_format($payroll->holiday_pay, 2) }}</div>
                <small style="color:#718096;">Holiday Pay</small>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;text-align:center;border:2px solid #667eea;">
                <div style="color:#2d3748;font-weight:bold;font-size:18px;">₱{{ number_format($payroll->net_salary, 2) }}</div>
                <small style="color:#718096;">Net Pay</small>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;margin-bottom:15px;font-size:14px;color:#718096;">
            <div>
                <strong>Period:</strong> {{ $payroll->payroll_period }}<br>
                <strong>Days Worked:</strong> {{ $payroll->days_worked }}
            </div>
            <div style="text-align:right;">
                <strong>Pay Date:</strong> {{ $payroll->pay_date ? \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') : 'Not set' }}<br>
                <strong>Overtime Hours:</strong> {{ number_format($payroll->overtime_hours, 2) }}
            </div>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('admin.payroll.show', $payroll) }}" class="btn btn-primary" style="font-size:12px;padding:6px 12px;">
                <i class="fas fa-eye"></i> View Details
            </a>
            <a href="{{ route('admin.payroll.payslip', $payroll) }}" class="btn btn-success" target="_blank" style="font-size:12px;padding:6px 12px;">
                <i class="fas fa-file-alt"></i> View Payslip
            </a>
            <a href="{{ route('admin.payroll.payslip.pdf', $payroll) }}" class="btn btn-danger" style="font-size:12px;padding:6px 12px;">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
            
            @if($payroll->status == 'pending')
            <form action="{{ route('admin.payroll.authorize', $payroll) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-warning" style="font-size:12px;padding:6px 12px;" onclick="return confirm('Authorize this payroll?')">
                    <i class="fas fa-check"></i> Authorize
                </button>
            </form>
            @endif
            
            @if($payroll->status == 'authorized')
            <form action="{{ route('admin.payroll.disburse', $payroll) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-info" style="font-size:12px;padding:6px 12px;" onclick="return confirm('Mark as disbursed?')">
                    <i class="fas fa-money-bill"></i> Disburse
                </button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:40px;color:#718096;">
        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:15px;"></i>
        <h5>No payroll records found</h5>
        <p>Process your first payroll to get started.</p>
    </div>
    @endforelse
    
    @if($payrolls->hasPages())
    <div style="text-align:center;margin-top:20px;">
        {{ $payrolls->links() }}
    </div>
    @endif
</div>

@endsection