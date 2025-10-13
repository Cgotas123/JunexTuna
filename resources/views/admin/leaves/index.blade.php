@extends('admin.layout.app')

@section('title', 'Leave Requests')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-umbrella-beach"></i> Leave Requests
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

<!-- Leave Requests -->
<div class="card">
    <h5><i class="fas fa-list"></i> Leave Requests</h5>
    
    @forelse($leaves as $leave)
    <div style="background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:15px;border-left:4px solid 
        @if($leave->status == 'pending') #ffc107
        @elseif($leave->status == 'approved') #28a745
        @else #dc3545 @endif;">
        
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;">
            <div>
                <h6 style="margin:0 0 5px 0;color:#2d3748;">{{ $leave->employee->first_name ?? 'Unknown' }} {{ $leave->employee->last_name ?? 'Employee' }}</h6>
                <small style="color:#718096;">{{ $leave->type }} Leave</small>
            </div>
            <div style="text-align:right;">
                <span class="badge badge-@if($leave->status == 'pending')warning @elseif($leave->status == 'approved')success @else danger @endif">
                    {{ ucfirst($leave->status) }}
                </span>
                <div style="color:#718096;font-size:12px;margin-top:5px;">
                    {{ $leave->created_at->format('M d, Y h:i A') }}
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-bottom:15px;">
            <div style="background:white;padding:15px;border-radius:6px;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">Start Date</div>
                <div style="font-weight:600;">{{ $leave->start_date ? $leave->start_date->format('M d, Y') : 'Not set' }}</div>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">End Date</div>
                <div style="font-weight:600;">{{ $leave->end_date ? $leave->end_date->format('M d, Y') : 'Not set' }}</div>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">Days</div>
                <div style="font-weight:600;color:#667eea;">{{ $leave->days ?? 0 }} days</div>
            </div>
        </div>

        <div style="background:white;padding:15px;border-radius:6px;margin-bottom:15px;">
            <div style="color:#718096;font-size:12px;margin-bottom:5px;">Reason</div>
            <div>{{ $leave->reason ?? 'No reason provided' }}</div>
        </div>

        @if($leave->status == 'pending')
        <div style="display:flex;gap:10px;">
            <form action="{{ route('admin.leaves.approve', $leave) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this leave request?')">
                    <i class="fas fa-check"></i> Approve
                </button>
            </form>
            <form action="{{ route('admin.leaves.reject', $leave) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this leave request?')">
                    <i class="fas fa-times"></i> Reject
                </button>
            </form>
        </div>
        @endif

        @if($leave->status != 'pending' && $leave->processed_at)
        <div style="background:white;padding:15px;border-radius:6px;font-size:14px;color:#718096;">
            <strong>Processed:</strong> {{ $leave->processed_at->format('M d, Y h:i A') }}<br>
            <strong>Processed by:</strong> {{ $leave->processed_by ?? 'Unknown' }}
        </div>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:40px;color:#718096;">
        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:15px;"></i>
        <h6>No Leave Requests</h6>
        <p>There are no leave requests to review at this time.</p>
    </div>
    @endforelse
    
    @if($leaves->hasPages())
    <div style="margin-top:20px;">
        {{ $leaves->links() }}
    </div>
    @endif
</div>

@endsection
