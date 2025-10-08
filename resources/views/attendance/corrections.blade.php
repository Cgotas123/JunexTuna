@extends('Layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-edit"></i> Attendance Corrections
    </h1>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3>TOTAL REQUESTS</h3>
            <div class="number">{{ $corrections->count() }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-user-clock"></i>
            <h3>PENDING</h3>
            <div class="number">{{ $corrections->where('status', 'pending')->count() }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <h3>APPROVED</h3>
            <div class="number">{{ $corrections->where('status', 'approved')->count() }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-times-circle"></i>
            <h3>REJECTED</h3>
            <div class="number">{{ $corrections->where('status', 'rejected')->count() }}</div>
        </div>
    </div>

    <!-- Request Correction Form -->
    <div class="card" style="margin-bottom: 30px;">
        <h3 style="color: #2d3748; margin-bottom: 20px;">
            <i class="fas fa-paper-plane"></i> Request Correction
        </h3>
        
        @if(session('success'))
            <div style="background: #48bb78; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #f56565; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('attendance.requestCorrection') }}" method="POST">
            @csrf
            <div class="grid">
                <div>
                    <label>Correction Date *</label>
                    <input type="date" name="correction_date" class="form-control" value="{{ old('correction_date') }}" required max="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label>Requested Clock In Time *</label>
                    <input type="time" name="requested_clock_in" class="form-control" value="{{ old('requested_clock_in') }}" required>
                </div>
                <div>
                    <label>Requested Clock Out Time *</label>
                    <input type="time" name="requested_clock_out" class="form-control" value="{{ old('requested_clock_out') }}" required>
                </div>
            </div>
            <div style="margin-top: 20px;">
                <label>Reason for Correction *</label>
                <textarea name="reason" class="form-control" rows="4" placeholder="Please explain why you need this time correction..." required>{{ old('reason') }}</textarea>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-paper-plane"></i> Submit Correction Request
                </button>
            </div>
        </form>
    </div>

    <!-- Correction Requests List -->
    <div class="card">
        <h3 style="color: #2d3748; margin-bottom: 20px;">
            <i class="fas fa-list"></i> Correction Requests
        </h3>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Requested Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($corrections as $correction)
                    <tr>
                        <td>
                            <strong>{{ \Carbon\Carbon::parse($correction->correction_date)->format('M d, Y') }}</strong>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 2px;">
                                <span>In: <strong>{{ \Carbon\Carbon::parse($correction->requested_clock_in)->format('h:i A') }}</strong></span>
                                <span>Out: <strong>{{ \Carbon\Carbon::parse($correction->requested_clock_out)->format('h:i A') }}</strong></span>
                            </div>
                        </td>
                        <td>
                            <div style="max-width: 200px;">
                                <strong>{{ Str::limit($correction->reason, 80) }}</strong>
                                @if(strlen($correction->reason) > 80)
                                <br>
                                <button type="button" onclick="alert('{{ addslashes($correction->reason) }}')" 
                                        style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 12px; padding: 0;">
                                    View full reason
                                </button>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span style="padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
                                background: {{ $correction->status == 'approved' ? '#48bb78' : ($correction->status == 'rejected' ? '#f56565' : '#ed8936') }};
                                color: white;">
                                {{ ucfirst($correction->status) }}
                            </span>
                            @if($correction->admin_notes)
                            <br>
                            <small style="color: #718096; font-size: 11px;">
                                {{ Str::limit($correction->admin_notes, 40) }}
                            </small>
                            @endif
                        </td>
                        <td>
                            {{ $correction->created_at->format('M d, Y') }}
                            <br>
                            <small style="color: #718096;">
                                {{ $correction->created_at->format('h:i A') }}
                            </small>
                        </td>
                        <td>
                            @if($correction->status == 'pending')
                                @if(auth()->user()->isAdmin || auth()->user()->role == 'admin')
                                <div style="display: flex; gap: 5px;">
                                    <form action="{{ route('attendance.approveCorrection', $correction->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this correction request?')">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('attendance.rejectCorrection', $correction->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this correction request?')">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span style="color: #718096; font-size: 12px;">Waiting for approval</span>
                                @endif
                            @else
                                <span style="color: #718096; font-size: 12px;">
                                    Reviewed on {{ $correction->reviewed_at ? $correction->reviewed_at->format('M d, Y') : 'N/A' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #718096;">
                            <i class="fas fa-edit fa-3x" style="margin-bottom: 20px; opacity: 0.5;"></i>
                            <br>
                            No correction requests found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table-responsive {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        padding: 15px;
        text-align: left;
    }
    table td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    table tr:hover {
        background-color: #f7fafc;
    }
    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-success { background: #48bb78; color: white; }
    .btn-warning { background: #ed8936; color: white; }
    .btn-info { background: #4299e1; color: white; }
    .btn-danger { background: #f56565; color: white; }
    .btn-secondary { background: #a0aec0; color: white; }
    .btn-sm { padding: 6px 12px; font-size: 12px; }
    
    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        font-size: 14px;
    }
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px;
        border-radius: 10px;
        color: white;
        box-shadow: 0 4px 15px rgba(102,126,234,0.3);
    }
    .stat-card i {
        font-size: 32px;
        margin-bottom: 10px;
        opacity: 0.9;
    }
    .stat-card h3 {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
        opacity: 0.9;
    }
    .stat-card .number {
        font-size: 28px;
        font-weight: 700;
    }
    
    .grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .page-title {
        color: #2d3748;
        font-size: 32px;
        margin-bottom: 30px;
    }
</style>
@endsection