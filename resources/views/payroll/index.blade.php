@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-money-bill-wave"></i> Payroll Management</h1>

    <div class="card" style="margin-bottom: 30px;">
        <h2 style="color:#2d3748;margin-bottom:20px;">Process Payroll</h2>
        <form action="{{ route('payroll.process') }}" method="POST">
            @csrf
            <div class="grid">
                <div>
                    <label>Pay Period</label>
                    <input type="text" name="payroll_period" class="form-control" placeholder="e.g., October 2024" required>
                </div>
                <div>
                    <label>Pay Date</label>
                    <input type="date" name="pay_date" class="form-control" required>
                </div>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-calculator"></i> Process Payroll
                </button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="color:#2d3748;margin-bottom:20px;">Payroll History</h2>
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
                    <td>{{ \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') }}</td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 6px; 
                            background: {{ $payroll->status == 'paid' ? '#48bb78' : ($payroll->status == 'approved' ? '#4299e1' : ($payroll->status == 'processed' ? '#ed8936' : '#a0aec0')) }};
                            color: white;">
                            {{ ucfirst($payroll->status) }}
                        </span>
                    </td>
                    <td>₱{{ number_format($payroll->net_salary, 2) }}</td>
                    <td>{{ $payroll->employee ? $payroll->employee->first_name . ' ' . $payroll->employee->last_name : 'Employee Not Found' }}</td>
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
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection