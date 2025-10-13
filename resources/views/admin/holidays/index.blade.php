@extends('admin.layout.app')

@section('title', 'Holiday Management')

@section('content')

<!-- Page Title -->
<div class="page-title">
    <i class="fas fa-calendar-day"></i> Holiday Management
</div>

<!-- Stats Cards -->
<div class="payroll-stats">
    <div class="stat-box">
        <div class="number">{{ $totalHolidays ?? 0 }}</div>
        <div class="label">Total Holidays</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $regularHolidays ?? 0 }}</div>
        <div class="label">Regular Holidays</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $specialHolidays ?? 0 }}</div>
        <div class="label">Special Holidays</div>
    </div>
    <div class="stat-box">
        <div class="number">{{ $nationalHolidays ?? 0 }}</div>
        <div class="label">National Holidays</div>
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

<!-- Add Holiday Button -->
<div class="card">
    <h5><i class="fas fa-plus-circle"></i> Add New Holiday</h5>
    <p style="color:#718096;margin-bottom:20px;">Create a new holiday entry for payroll calculations.</p>
    <a href="{{ route('admin.holidays.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Holiday
    </a>
</div>

<!-- Holiday List -->
<div class="card">
    <h5><i class="fas fa-list"></i> Holiday List</h5>
    
    @forelse($holidays as $holiday)
    <div style="background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:15px;border-left:4px solid 
        @if($holiday->type == 'regular') #28a745
        @elseif($holiday->type == 'special') #ffc107
        @else #dc3545 @endif;">
        
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;">
            <div>
                <h6 style="margin:0 0 5px 0;color:#2d3748;">{{ $holiday->name }}</h6>
                <small style="color:#718096;">{{ $holiday->date ? $holiday->date->format('F d, Y (l)') : 'Date not set' }}</small>
            </div>
            <div style="text-align:right;">
                <span class="badge badge-@if($holiday->type == 'regular')success @elseif($holiday->type == 'special')warning @else danger @endif">
                    {{ ucfirst($holiday->type) }} Holiday
                </span>
                @if($holiday->recurring)
                <div style="color:#718096;font-size:12px;margin-top:5px;">
                    <i class="fas fa-repeat"></i> Recurring
                </div>
                @endif
            </div>
        </div>

        @if($holiday->description)
        <div style="background:white;padding:15px;border-radius:6px;margin-bottom:15px;">
            <div style="color:#718096;font-size:12px;margin-bottom:5px;">Description</div>
            <div>{{ $holiday->description }}</div>
        </div>
        @endif

        <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.holidays.edit', $holiday) }}" class="btn btn-info btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('admin.holidays.destroy', $holiday) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this holiday?')">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:40px;color:#718096;">
        <i class="fas fa-calendar-day" style="font-size:48px;margin-bottom:15px;"></i>
        <h6>No Holidays Found</h6>
        <p>No holidays have been added yet. Add your first holiday to get started.</p>
        <a href="{{ route('admin.holidays.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add First Holiday
        </a>
    </div>
    @endforelse
    
    @if(isset($holidays) && $holidays->hasPages())
    <div style="margin-top:20px;">
        {{ $holidays->links() }}
    </div>
    @endif
</div>

@endsection
