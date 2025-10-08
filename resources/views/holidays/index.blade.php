@extends('Layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-calendar-day"></i> Holiday Management
    </h1>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <h3>TOTAL HOLIDAYS</h3>
            <div class="number">{{ $holidays->count() }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-star"></i>
            <h3>REGULAR HOLIDAYS</h3>
            <div class="number">{{ $holidays->where('type', 'regular')->count() }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-calendar-check"></i>
            <h3>SPECIAL HOLIDAYS</h3>
            <div class="number">{{ $holidays->where('type', 'special_non_working')->count() }}</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-flag"></i>
            <h3>NATIONAL HOLIDAYS</h3>
            <div class="number">{{ $holidays->where('type', 'national')->count() }}</div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="color: #2d3748; margin: 0;">
                <i class="fas fa-list"></i> Holidays List
            </h3>
            <a href="{{ route('holidays.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Add New Holiday
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div style="background: #48bb78; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Upcoming Holidays -->
    @if($upcomingHolidays->count() > 0)
    <div class="card" style="margin-bottom: 20px;">
        <h3 style="color: #2d3748; margin-bottom: 15px;">
            <i class="fas fa-clock"></i> Upcoming Holidays
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            @foreach($upcomingHolidays as $holiday)
            <div style="background: #f7fafc; padding: 15px; border-radius: 8px; border-left: 4px solid #667eea;">
                <div style="font-weight: 600; color: #2d3748;">{{ $holiday->name }}</div>
                <div style="color: #718096; font-size: 14px;">
                    {{ $holiday->date->format('M d, Y') }}
                </div>
                <div>
                    <span style="padding: 2px 8px; border-radius: 12px; font-size: 12px; 
                        background: {{ $holiday->type == 'regular' ? '#4299e1' : ($holiday->type == 'special_non_working' ? '#ed8936' : '#48bb78') }};
                        color: white;">
                        {{ $holiday->formatted_type }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Holidays Table -->
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Holiday Name</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Recurring</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $holiday)
                    <tr>
                        <td>
                            <strong>{{ $holiday->name }}</strong>
                            @if($holiday->is_today)
                            <span style="background: #e53e3e; color: white; padding: 2px 6px; border-radius: 10px; font-size: 10px; margin-left: 5px;">
                                TODAY
                            </span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $holiday->date->format('M d, Y') }}</strong>
                            <br>
                            <small style="color: #718096;">
                                {{ $holiday->date->format('l') }}
                            </small>
                        </td>
                        <td>
                            <span style="padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: 600;
                                background: {{ $holiday->type == 'regular' ? '#4299e1' : ($holiday->type == 'special_non_working' ? '#ed8936' : '#48bb78') }};
                                color: white;">
                                {{ $holiday->formatted_type }}
                            </span>
                        </td>
                        <td>
                            @if($holiday->description)
                                {{ Str::limit($holiday->description, 50) }}
                            @else
                                <span style="color: #a0aec0;">No description</span>
                            @endif
                        </td>
                        <td>
                            @if($holiday->is_recurring)
                                <span style="color: #48bb78;">
                                    <i class="fas fa-sync-alt"></i> Yes
                                </span>
                            @else
                                <span style="color: #a0aec0;">
                                    <i class="fas fa-times"></i> No
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('holidays.edit', $holiday) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('holidays.destroy', $holiday) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this holiday?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #718096;">
                            <i class="fas fa-calendar-times fa-3x" style="margin-bottom: 20px; opacity: 0.5;"></i>
                            <br>
                            No holidays found. 
                            <br>
                            <a href="{{ route('holidays.create') }}" style="color: #667eea; text-decoration: none;">
                                Add your first holiday
                            </a>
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
    .btn-info { background: #4299e1; color: white; }
    .btn-danger { background: #f56565; color: white; }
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