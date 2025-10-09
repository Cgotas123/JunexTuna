@extends('Layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">
            <i class="fas fa-edit"></i> Attendance Correction Requests
        </h1>
        <a href="{{ route('attendance.corrections.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Request Correction
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">TOTAL REQUESTS</h5>
                    <h2 class="mb-0">{{ $stats['total_requests'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">PENDING</h5>
                    <h2 class="mb-0">{{ $stats['pending'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">APPROVED</h5>
                    <h2 class="mb-0">{{ $stats['approved'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">REJECTED</h5>
                    <h2 class="mb-0">{{ $stats['rejected'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Correction Requests Table -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Correction Requests</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                </div>
            @endif

            @if($corrections->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Current Time</th>
                                <th>Requested Time</th>
                                <th>Type</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($corrections as $correction)
                                <tr>
                                    <td>{{ $correction->correction_date->format('M d, Y') }}</td>
                                    <td>
                                        <small class="text-muted">In: {{ $correction->formatted_current_clock_in }}</small><br>
                                        <small class="text-muted">Out: {{ $correction->formatted_current_clock_out }}</small>
                                    </td>
                                    <td>
                                        <strong>In: {{ $correction->formatted_requested_clock_in }}</strong><br>
                                        <strong>Out: {{ $correction->formatted_requested_clock_out }}</strong>
                                    </td>
                                    <td>
                                        @php
                                            $typeLabels = [
                                                'clock_in' => 'Clock In',
                                                'clock_out' => 'Clock Out', 
                                                'both_times' => 'Both Times',
                                                'no_change' => 'No Change'
                                            ];
                                        @endphp
                                        <span class="badge bg-info">{{ $typeLabels[$correction->correction_type] ?? $correction->correction_type }}</span>
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($correction->reason, 50) }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $correction->status_badge }}">
                                            {{ ucfirst($correction->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            @if($correction->isPending() && (Auth::user()->is_admin || $correction->employee_id == Auth::id()))
                                                <a href="{{ route('attendance.corrections.edit', $correction) }}" 
                                                   class="btn btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                            
                                            @if(Auth::user()->is_admin && $correction->isPending())
                                                <form action="{{ route('attendance.corrections.approve', $correction) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-success" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('attendance.corrections.reject', $correction) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-danger" title="Reject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            @if($correction->isPending() && (Auth::user()->is_admin || $correction->employee_id == Auth::id()))
                                                <form action="{{ route('attendance.corrections.destroy', $correction) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this request?')"
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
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
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h4>No correction requests found.</h4>
                    <p class="text-muted">You haven't submitted any correction requests yet.</p>
                    <a href="{{ route('attendance.corrections.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Create Your First Request
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.page-title {
    color: #2c3e50;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0;
}

.card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 10px;
}

.card-header {
    background: #f8f9fa !important;
    border-bottom: 1px solid #e9ecef;
    padding: 1rem 1.5rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}
</style>
@endsection