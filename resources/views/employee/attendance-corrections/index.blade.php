@extends('admin.layout.app')

@section('title', 'Attendance Correction Requests')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-edit"></i> Attendance Correction Requests
</div>

<!-- Stats Cards -->
<div class="payroll-stats">
    <div class="stat-box">
        <div class="number">{{ $stats['total_requests'] ?? 0 }}</div>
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

<!-- Request New Correction -->
<div class="card">
    <h5><i class="fas fa-plus-circle"></i> Request New Correction</h5>
    <p style="color:#718096;margin-bottom:20px;">Submit a request to correct your attendance records for clock-in/clock-out times.</p>
    <a href="{{ route('employee.corrections.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Request Correction
    </a>
</div>

<!-- Correction Requests -->
<div class="card">
    <h5><i class="fas fa-list"></i> My Correction Requests</h5>
    
    @forelse($corrections as $correction)
    <div style="background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:15px;border-left:4px solid 
        @if($correction->status == 'pending') #ffc107
        @elseif($correction->status == 'approved') #28a745
        @else #dc3545 @endif;">
        
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;">
            <div>
                <h6 style="margin:0 0 5px 0;color:#2d3748;">Correction Request #{{ $correction->id }}</h6>
                <small style="color:#718096;">{{ $correction->correction_date ? $correction->correction_date->format('M d, Y') : 'Date not set' }}</small>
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

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:15px;">
            <div style="background:white;padding:15px;border-radius:6px;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">Current Times</div>
                <div style="font-weight:600;">
                    In: {{ $correction->current_clock_in ? \Carbon\Carbon::parse($correction->current_clock_in)->format('h:i A') : 'Not set' }}<br>
                    Out: {{ $correction->current_clock_out ? \Carbon\Carbon::parse($correction->current_clock_out)->format('h:i A') : 'Not set' }}
                </div>
            </div>
            <div style="background:white;padding:15px;border-radius:6px;">
                <div style="color:#718096;font-size:12px;margin-bottom:5px;">Requested Times</div>
                <div style="font-weight:600;color:#667eea;">
                    In: {{ \Carbon\Carbon::parse($correction->requested_clock_in)->format('h:i A') }}<br>
                    Out: {{ \Carbon\Carbon::parse($correction->requested_clock_out)->format('h:i A') }}
                </div>
            </div>
        </div>

        <div style="background:white;padding:15px;border-radius:6px;margin-bottom:15px;">
            <div style="color:#718096;font-size:12px;margin-bottom:5px;">Reason</div>
            <div>{{ $correction->reason }}</div>
        </div>

        @if($correction->status != 'pending')
        <div style="background:white;padding:15px;border-radius:6px;font-size:14px;color:#718096;">
            <strong>Processed:</strong> {{ $correction->processed_at ? $correction->processed_at->format('M d, Y h:i A') : 'Not processed' }}<br>
            <strong>Processed by:</strong> {{ $correction->processed_by ?? 'Unknown' }}
        </div>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:40px;color:#718096;">
        <i class="fas fa-inbox" style="font-size:48px;margin-bottom:15px;"></i>
        <h6>No correction requests found</h6>
        <p>You haven't submitted any attendance correction requests yet.</p>
        <a href="{{ route('employee.corrections.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Submit Your First Request
        </a>
    </div>
    @endforelse
    
    @if($corrections->hasPages())
    <div style="margin-top:20px;">
        {{ $corrections->links() }}
    </div>
    @endif
</div>

@endsection