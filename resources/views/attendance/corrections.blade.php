@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-edit"></i> Attendance Correction Requests</h1>

    <div class="card">
        <table class="table table-bordered">
            <thead style="background: #667eea; color: white;">
                <tr>
                    <th>Employee</th>
                    <th>Original Date</th>
                    <th>Corrected Date</th>
                    <th>Clock In</th>
                    <th>Clock Out</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($corrections as $correction)
                <tr>
                    <td>{{ $correction->employee->first_name }} {{ $correction->employee->last_name }}</td>
                    <td>{{ $correction->attendance->date->format('M d, Y') }}</td>
                    <td>{{ $correction->correct_date->format('M d, Y') }}</td>
                    <td>{{ $correction->correct_clock_in ? $correction->correct_clock_in->format('h:i A') : '--' }}</td>
                    <td>{{ $correction->correct_clock_out ? $correction->correct_clock_out->format('h:i A') : '--' }}</td>
                    <td>{{ Str::limit($correction->reason, 50) }}</td>
                    <td>
                        <span style="padding: 5px 10px; border-radius: 6px; 
                            background: {{ $correction->status == 'approved' ? '#48bb78' : ($correction->status == 'rejected' ? '#f56565' : '#ed8936') }};
                            color: white;">
                            {{ ucfirst($correction->status) }}
                        </span>
                    </td>
                    <td>
                        @if($correction->status == 'pending')
                        <div style="display: flex; gap: 5px;">
                            <form action="{{ route('attendance.approveCorrection', $correction) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                            <form action="{{ route('attendance.rejectCorrection', $correction) }}" method="POST">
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