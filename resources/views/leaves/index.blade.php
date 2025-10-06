@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-umbrella-beach"></i> Leave Management</h1>

    <div class="card" style="margin-bottom: 30px;">
        <h2 style="color:#2d3748;margin-bottom:20px;">Request Leave</h2>
        <form action="{{ route('leaves.store') }}" method="POST">
            @csrf
            <div class="grid">
                <div>
                    <label>Employee</label>
                    <select name="employee_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Leave Type</label>
                    <select name="type" class="form-control" required>
                        <option value="vacation">Vacation</option>
                        <option value="sick">Sick Leave</option>
                        <option value="emergency">Emergency</option>
                        <option value="maternity">Maternity</option>
                        <option value="paternity">Paternity</option>
                    </select>
                </div>
                <div>
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div>
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            <div style="margin-top: 15px;">
                <label>Reason</label>
                <textarea name="reason" class="form-control" rows="3" required></textarea>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-paper-plane"></i> Submit Request
                </button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="color:#2d3748;margin-bottom:20px;">Leave Requests</h2>
        <table class="table table-bordered">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Period</th>
                    <th>Days</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaves as $leave)
                <tr>
                    <td>{{ $leave->employee->first_name }} {{ $leave->employee->last_name }}</td>
                    <td>{{ ucfirst($leave->type) }}</td>
                    <td>{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d, Y') }}</td>
                    <td>{{ $leave->days }}</td>
                    <td>{{ Str::limit($leave->reason, 50) }}</td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 6px; 
                            background: {{ $leave->status == 'approved' ? '#48bb78' : ($leave->status == 'rejected' ? '#f56565' : '#ed8936') }};
                            color: white;">
                            {{ ucfirst($leave->status) }}
                        </span>
                    </td>
                    <td>
                        @if($leave->status == 'pending')
                        <div style="display: flex; gap: 5px;">
                            <form action="{{ route('leaves.approve', $leave) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                            <form action="{{ route('leaves.reject', $leave) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection