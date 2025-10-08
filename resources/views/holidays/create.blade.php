@extends('Layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-plus"></i> Add New Holiday
    </h1>

    <div class="card">
        <form action="{{ route('holidays.store') }}" method="POST">
            @csrf
            
            <div class="grid">
                <div>
                    <label>Holiday Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required 
                           placeholder="e.g., New Year's Day">
                </div>
                <div>
                    <label>Date *</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <label>Holiday Type *</label>
                <select name="type" class="form-control" required>
                    <option value="">Select Holiday Type</option>
                    <option value="regular" {{ old('type') == 'regular' ? 'selected' : '' }}>Regular Holiday</option>
                    <option value="special_non_working" {{ old('type') == 'special_non_working' ? 'selected' : '' }}>Special Non-Working Holiday</option>
                    <option value="national" {{ old('type') == 'national' ? 'selected' : '' }}>National Holiday</option>
                </select>
            </div>

            <div style="margin-top: 20px;">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" 
                          placeholder="Optional description about the holiday">{{ old('description') }}</textarea>
            </div>

            <div style="margin-top: 20px;">
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}>
                    <span>Recurring Holiday (repeats every year)</span>
                </label>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save Holiday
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