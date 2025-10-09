@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-money-bill-wave"></i> Payroll Management</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card" style="margin-bottom: 30px;">
        <h2 style="color:#2d3748;margin-bottom:20px;">Process Payroll</h2>
        
        @if($employees->count() > 0)
        <form action="{{ route('payroll.process') }}" method="POST">
            @csrf
            <div class="grid">
                <div>
                    <label>Pay Period</label>
                    <input type="text" name="payroll_period" class="form-control" placeholder="e.g., October 2024" required value="{{ date('F Y') }}">
                </div>
                <div>
                    <label>Pay Date</label>
                    <input type="date" name="pay_date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-calculator"></i> Process Payroll for {{ $employees->count() }} Employees
                </button>
            </div>
        </form>
        @else
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> No active employees found. Please add employees first.
        </div>
        @endif
    </div>

    <div class="card">
        <h2 style="color:#2d3748;margin-bottom:20px;">Payroll History</h2>
        
        @if($payrolls->count() > 0)
        <table class="table table-bordered">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th>Pay Period</th>
                    <th>Pay Date</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Employee</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payrolls as $payroll)
                <tr>
                    <td>{{ $payroll->payroll_period }}</td>
                    <td>{{ $payroll->pay_date ? \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') : 'Not set' }}</td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 6px; 
                            background: {{ $payroll->status == 'paid' ? '#48bb78' : ($payroll->status == 'approved' ? '#4299e1' : ($payroll->status == 'processed' ? '#ed8936' : '#a0aec0')) }};
                            color: white;">
                            {{ ucfirst($payroll->status) }}
                        </span>
                    </td>
                    <td>₱{{ number_format($payroll->net_salary, 2) }}</td>
                    <td>
                        @if($payroll->employee)
                            {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}
                        @else
                            <span style="color: #e53e3e;">Employee Not Found</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <a href="{{ route('payroll.show', $payroll) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                            @if($payroll->status == 'processed')
                            <form action="{{ route('payroll.authorize', $payroll) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-warning btn-sm">
                                    <i class="fas fa-check-circle"></i> Authorize
                                </button>
                            </form>
                            @endif
                            @if($payroll->status == 'approved')
                            <form action="{{ route('payroll.disburse', $payroll) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-money-bill-wave"></i> Disburse
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('payroll.destroy', $payroll) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this payroll?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No payroll records found. Process payroll to get started.
        </div>
        @endif
    </div>
@endsection