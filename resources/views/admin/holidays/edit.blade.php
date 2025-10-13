@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-edit"></i> Edit Holiday
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('holidays.update', $holiday) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="name">Holiday Name *</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $holiday->name) }}" required>
                </div>
                <div>
                    <label for="date">Date *</label>
                    <input type="date" id="date" name="date" class="form-control" value="{{ old('date', $holiday->date->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="type">Holiday Type *</label>
                    <select id="type" name="type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="regular" {{ old('type', $holiday->type) == 'regular' ? 'selected' : '' }}>Regular Holiday</option>
                        <option value="special" {{ old('type', $holiday->type) == 'special' ? 'selected' : '' }}>Special Holiday</option>
                        <option value="national" {{ old('type', $holiday->type) == 'national' ? 'selected' : '' }}>National Holiday</option>
                    </select>
                </div>
                <div>
                    <label for="is_recurring" style="display: flex; align-items: center; margin-top: 25px;">
                        <input type="checkbox" id="is_recurring" name="is_recurring" value="1" 
                               {{ old('is_recurring', $holiday->is_recurring) ? 'checked' : '' }} style="margin-right: 8px;">
                        Recurring Holiday (Yearly)
                    </label>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $holiday->description) }}</textarea>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Holiday
                </button>
                <a href="{{ route('holidays.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Holidays
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .grid {
        display: grid;
    }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d2d6dc;
        border-radius: 6px;
        font-size: 14px;
    }
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #374151;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background-color: #fed7d7;
        border: 1px solid #feb2b2;
        color: #c53030;
    }
    .btn {
        padding: 10px 20px;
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
    .btn-secondary { background: #a0aec0; color: white; }
    
    .card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .page-title {
        color: #2d3748;
        font-size: 32px;
        margin-bottom: 30px;
    }
</style>
@endsection