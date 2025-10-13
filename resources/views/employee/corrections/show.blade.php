<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction Request Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7fafc;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h1 {
            color: #2d3748;
            margin-bottom: 5px;
        }
        .details-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .detail-group {
            background: #f7fafc;
            padding: 15px;
            border-radius: 6px;
        }
        .detail-label {
            font-size: 12px;
            color: #718096;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: 600;
        }
        .detail-value {
            font-weight: 600;
            color: #2d3748;
            font-size: 16px;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-warning {
            background: #feebc8;
            color: #7c2d12;
        }
        .badge-success {
            background: #c6f6d5;
            color: #22543d;
        }
        .badge-danger {
            background: #fed7d7;
            color: #742a2a;
        }
        .reason-section {
            background: #f7fafc;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .reason-label {
            font-size: 14px;
            color: #718096;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .reason-text {
            color: #2d3748;
            line-height: 1.6;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #4299e1;
            color: white;
        }
        .btn-primary:hover {
            background: #3182ce;
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #2d3748;
        }
        .btn-danger {
            background: #fc8181;
            color: white;
        }
        .btn-secondary:hover {
            background: #cbd5e0;
        }
        .btn-danger:hover {
            background: #e53e3e;
        }
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Correction Request Details</h1>
            <p style="color: #718096; margin-top: 5px;">View details of your correction request</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="details-container">
            <div class="detail-row">
                <div class="detail-group">
                    <div class="detail-label">Request Date</div>
                    <div class="detail-value">{{ $correction->created_at->format('F d, Y h:i A') }}</div>
                </div>
                <div class="detail-group">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        @if($correction->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($correction->status == 'approved')
                            <span class="badge badge-success">Approved</span>
                        @else
                            <span class="badge badge-danger">Rejected</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-group">
                    <div class="detail-label">Correction Date</div>
                    <div class="detail-value">{{ $correction->correction_date->format('F d, Y') }}</div>
                </div>
                <div class="detail-group">
                    <div class="detail-label">Correction Type</div>
                    <div class="detail-value">{{ ucfirst(str_replace('_', ' ', $correction->correction_type)) }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-group">
                    <div class="detail-label">Current Clock In</div>
                    <div class="detail-value">
                        {{ $correction->current_clock_in ? \Carbon\Carbon::parse($correction->current_clock_in)->format('h:i A') : 'Not set' }}
                    </div>
                </div>
                <div class="detail-group">
                    <div class="detail-label">Requested Clock In</div>
                    <div class="detail-value">
                        {{ \Carbon\Carbon::parse($correction->requested_clock_in)->format('h:i A') }}
                    </div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-group">
                    <div class="detail-label">Current Clock Out</div>
                    <div class="detail-value">
                        {{ $correction->current_clock_out ? \Carbon\Carbon::parse($correction->current_clock_out)->format('h:i A') : 'Not set' }}
                    </div>
                </div>
                <div class="detail-group">
                    <div class="detail-label">Requested Clock Out</div>
                    <div class="detail-value">
                        {{ \Carbon\Carbon::parse($correction->requested_clock_out)->format('h:i A') }}
                    </div>
                </div>
            </div>

            @if($correction->processed_at)
                <div class="detail-row">
                    <div class="detail-group">
                        <div class="detail-label">Processed Date</div>
                        <div class="detail-value">{{ $correction->processed_at->format('F d, Y h:i A') }}</div>
                    </div>
                    <div class="detail-group">
                        <div class="detail-label">Processed By</div>
                        <div class="detail-value">{{ $correction->processed_by ?? 'System' }}</div>
                    </div>
                </div>
            @endif

            <div class="reason-section">
                <div class="reason-label">Reason for Correction</div>
                <div class="reason-text">{{ $correction->reason }}</div>
            </div>

            <div class="actions">
                <a href="{{ route('employee.corrections.index') }}" class="btn btn-secondary">Back to List</a>
                
                @if($correction->status == 'pending')
                    <form action="{{ route('employee.corrections.destroy', $correction) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this request?')" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Cancel Request</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
