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
            <i class="fas fa-list"></i>
            <h3>TOTAL REQUESTS</h3>
            <div class="number">{{ $stats['total_requests'] }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3>PENDING</h3>
            <div class="number">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <h3>APPROVED</h3>
            <div class="number">{{ $stats['approved'] }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-times-circle"></i>
            <h3>REJECTED</h3>
            <div class="number">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="color: #2d3748; margin: 0;">Correction Requests</h3>
            <a href="{{ route('attendance.corrections.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Request Correction
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div style="background: #48bb78; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f56565; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Corrections Table -->
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        @if(auth()->check() && auth()->user()->is_admin)
                        <th>Employee</th>
                        @endif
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
                    @forelse($corrections as $correction)
                    <tr>
                        @if(auth()->check() && auth()->user()->is_admin)
                        <td>
                            <strong>{{ $correction->employee->first_name }} {{ $correction->employee->last_name }}</strong>
                            <br>
                            <small style="color: #718096;">{{ $correction->employee->department }}</small>
                        </td>
                        @endif
                        <td>
                            <strong>{{ $correction->correction_date->format('M d, Y') }}</strong>
                            <br>
                            <small style="color: #718096;">{{ $correction->correction_date->format('l') }}</small>
                        </td>
                        <td>
                            @if($correction->current_clock_in)
                                <strong>In:</strong> {{ \Carbon\Carbon::parse($correction->current_clock_in)->format('h:i A') }}<br>
                            @endif
                            @if($correction->current_clock_out)
                                <strong>Out:</strong> {{ \Carbon\Carbon::parse($correction->current_clock_out)->format('h:i A') }}
                            @else
                                <span style="color: #a0aec0;">Not clocked out</span>
                            @endif
                        </td>
                        <td>
                            @if($correction->requested_clock_in)
                                <strong>In:</strong> {{ \Carbon\Carbon::parse($correction->requested_clock_in)->format('h:i A') }}<br>
                            @endif
                            @if($correction->requested_clock_out)
                                <strong>Out:</strong> {{ \Carbon\Carbon::parse($correction->requested_clock_out)->format('h:i A') }}
                            @else
                                <span style="color: #a0aec0;">-</span>
                            @endif
                        </td>
                        <td>
                            <span style="text-transform: capitalize; font-weight: 600;">
                                {{ str_replace('_', ' ', $correction->correction_type) }}
                            </span>
                        </td>
                        <td>
                            {{ Str::limit($correction->reason, 50) }}
                            @if(strlen($correction->reason) > 50)
                                <br><small><a href="#" onclick="showReason('{{ $correction->reason }}')">View full reason</a></small>
                            @endif
                        </td>
                        <td>
                            <span style="padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;
                                background: {{ $correction->status == 'pending' ? '#ed8936' : ($correction->status == 'approved' ? '#48bb78' : '#f56565') }};
                                color: white; text-transform: capitalize;">
                                {{ $correction->status }}
                            </span>
                            @if($correction->processed_at)
                                <br>
                                <small style="color: #718096;">
                                    {{ $correction->processed_at->format('M d, Y') }}
                                </small>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                @if($correction->isPending())
                                    @if(!(auth()->check() && auth()->user()->is_admin))
                                    <a href="{{ route('attendance.corrections.edit', $correction) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('attendance.corrections.destroy', $correction) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this correction request?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                    @else
                                    <form action="{{ route('attendance.corrections.approve', $correction) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" 
                                                onclick="return confirm('Approve this correction request?')">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('attendance.corrections.reject', $correction) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Reject this correction request?')">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                    @endif
                                @else
                                    <span style="color: #718096; font-size: 12px;">Processed</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->check() && auth()->user()->is_admin ? '8' : '7' }}" style="text-align: center; padding: 40px; color: #718096;">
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

<!-- Reason Modal -->
<div id="reasonModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; padding: 30px; border-radius: 10px; max-width: 500px; width: 90%;">
        <h3 style="margin-bottom: 15px;">Correction Reason</h3>
        <p id="reasonText" style="margin-bottom: 20px; line-height: 1.5;"></p>
        <button onclick="closeReason()" class="btn btn-secondary">Close</button>
    </div>
</div>

<script>
function showReason(reason) {
    document.getElementById('reasonText').textContent = reason;
    document.getElementById('reasonModal').style.display = 'flex';
}

function closeReason() {
    document.getElementById('reasonModal').style.display = 'none';
}
</script>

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
    .btn-info { background: #4299e1; color: white; }
    .btn-danger { background: #f56565; color: white; }
    .btn-secondary { background: #a0aec0; color: white; }
    .btn-sm { padding: 6px 12px; font-size: 12px; }
    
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