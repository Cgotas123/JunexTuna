@extends('Layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-edit"></i> Edit Holiday
    </h1>

    <div class="card">
        <form action="{{ route('holidays.update', $holiday) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid">
                <div>
                    <label>Holiday Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $holiday->name) }}" required>
                </div>
                <div>
                    <label>Date *</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $holiday->date->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <label>Holiday Type *</label>
                <select name="type" class="form-control" required>
                    <option value="">Select Holiday Type</option>
                    <option value="regular" {{ old('type', $holiday->type) == 'regular' ? 'selected' : '' }}>Regular Holiday</option>
                    <option value="special_non_working" {{ old('type', $holiday->type) == 'special_non_working' ? 'selected' : '' }}>Special Non-Working Holiday</option>
                    <option value="national" {{ old('type', $holiday->type) == 'national' ? 'selected' : '' }}>National Holiday</option>
                </select>
            </div>

            <div style="margin-top: 20px;">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $holiday->description) }}</textarea>
            </div>

            <div style="margin-top: 20px;">
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="is_recurring" value="1" {{ old('is_recurring', $holiday->is_recurring) ? 'checked' : '' }}>
                    <span>Recurring Holiday (repeats every year)</span>
                </label>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Holiday
                </button>
                <a href="{{ route('holidays.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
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
    .grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection