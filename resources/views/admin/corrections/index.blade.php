@extends('admin.layout.app')

@section('title', 'Attendance Corrections')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-stopwatch"></i> Attendance Corrections
</div>

<!-- Stats Cards -->
<div class="payroll-stats">
    <div class="stat-box">
        <div class="number">{{ $stats['total'] ?? 0 }}</div>
        <div class="label">Total Requests</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $stats['pending'] ?? 0 }}</div>
        <div class="label">Pending</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $stats['approved'] ?? 0 }}</div>
        <div class="label">Approved</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $stats['rejected'] ?? 0 }}</div>
        <div class="label">Rejected</div>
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

<!-- Correction Requests -->
<div class="card">
    <h5><i class="fas fa-list"></i> Employee Correction Requests</h5>
    
    @forelse($corrections as $correction)
    <div style="background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:15px;border-left:4px solid 
        @if($correction->status == 'pending') #ffc107
        @elseif($correction->status == 'approved') #28a745
        @else #dc3545 @endif;">
        
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;">
            <div>
                <h6 style="margin:0 0 5px 0;color:#2d3748;">{{ $correction->employee->first_name ?? 'Unknown' }} {{ $correction->employee->last_name ?? 'Employee' }}</h6>
                <small style="color:#718096;">{{ $correction->employee->position ?? 'Employee' }} - {{ $correction->employee->department ?? 'General' }}</small>
            </div>
            <div style="text-align:right;">
                <span class="badge badge-@if($correction->status == 'pending')warning @elseif($correction->status == 'approved')success @else danger @endif">
                    {{ ucfirst($correction->status) }}
                </span>
                <div style="color:#718096;font-size:12px;margin-top:5px;">
                    {{ $correction->created_at->format('M d, Y h:i A') }}
                </div>
            </div>
        </div>

        <div style="margin-bottom:15px;">
            <strong>Employee ID:</strong> {{ $correction->employee->employee_id ?? 'N/A' }}<br>
            <strong>Correction Date:</strong> {{ $correction->correction_date ? $correction->correction_date->format('M d, Y') : 'Not set' }}
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:15px;">
            <div style="background:white;padding:15px;border-radius:6px;border:2px solid #fc8181;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">Current Times</div>
                <div style="font-weight:600;">
                    <strong>Clock In:</strong> {{ $correction->current_clock_in ? \Carbon\Carbon::parse($correction->current_clock_in)->format('h:i A') : 'Not set' }}<br>
                    <strong>Clock Out:</strong> {{ $correction->current_clock_out ? \Carbon\Carbon::parse($correction->current_clock_out)->format('h:i A') : 'Not set' }}
                </div>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;border:2px solid #48bb78;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">Requested Times</div>
                <div style="font-weight:600;color:#667eea;">
                    <strong>Clock In:</strong> {{ \Carbon\Carbon::parse($correction->requested_clock_in)->format('h:i A') }}<br>
                    <strong>Clock Out:</strong> {{ \Carbon\Carbon::parse($correction->requested_clock_out)->format('h:i A') }}
                </div>
            </div>
        </div>

        <div style="background:white;padding:15px;border-radius:6px;margin-bottom:15px;">
            <div style="color:#718096;font-size:12px;margin-bottom:5px;"><strong>Reason for Correction</strong></div>
            <div>{{ $correction->reason }}</div>
        </div>

        @if($correction->status == 'pending')
        <div style="display:flex;gap:10px;">
            <form action="{{ route('admin.corrections.approve', $correction) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this correction request?')">
                    <i class="fas fa-check"></i> Approve
                </button>
            </form>
            <form action="{{ route('admin.corrections.reject', $correction) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this correction request?')">
                    <i class="fas fa-times"></i> Reject
                </button>
            </form>
        </div>
        @endif

        @if($correction->status != 'pending' && $correction->processed_at)
        <div style="background:white;padding:15px;border-radius:6px;font-size:14px;color:#718096;">
            <strong>Processed:</strong> {{ $correction->processed_at->format('M d, Y h:i A') }}<br>
            <strong>Processed by:</strong> {{ $correction->processed_by ?? 'Unknown' }}
        </div>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:40px;color:#718096;">
        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:15px;"></i>
        <h6>No Correction Requests</h6>
        <p>There are no employee correction requests to review at this time.</p>
    </div>
    @endforelse
    
    @if($corrections->hasPages())
    <div style="margin-top:20px;">
        {{ $corrections->links() }}
    </div>
    @endif
</div>

@endsection
