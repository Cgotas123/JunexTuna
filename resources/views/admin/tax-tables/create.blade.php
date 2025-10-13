@extends('admin.layout.app')

@section('title', 'Create Tax Bracket')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Create Tax Bracket</h4>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.tax-tables.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="year" class="form-label">Tax Year <span class="text-danger">*</span></label>
                            <select class="form-control" id="year" name="year" required>
                                @foreach($years as $year)
                                    <option value="{{ $year }}" {{ old('year', now()->year) == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}" placeholder="e.g., Tax-exempt bracket">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bracket_min" class="form-label">Minimum Income <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="bracket_min" name="bracket_min" step="0.01" min="0" value="{{ old('bracket_min') }}" required>
                            <small class="form-text text-muted">Starting income for this bracket</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bracket_max" class="form-label">Maximum Income</label>
                            <input type="number" class="form-control" id="bracket_max" name="bracket_max" step="0.01" min="0" value="{{ old('bracket_max') }}">
                            <small class="form-text text-muted">Leave empty for highest bracket</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="tax_rate" class="form-label">Tax Rate <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="tax_rate" name="tax_rate" step="0.0001" min="0" max="1" value="{{ old('tax_rate') }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="form-text text-muted">Enter as decimal (e.g., 0.15 for 15%)</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="base_tax" class="form-label">Base Tax <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="base_tax" name="base_tax" step="0.01" min="0" value="{{ old('base_tax', '0') }}" required>
                            <small class="form-text text-muted">Fixed tax amount for this bracket</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="excess_rate" class="form-label">Excess Rate <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="excess_rate" name="excess_rate" step="0.0001" min="0" max="1" value="{{ old('excess_rate') }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="form-text text-muted">Rate applied to excess over minimum</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Create Tax Bracket
                        </button>
                        <a href="{{ route('admin.tax-tables.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tax Calculation Example -->
    <div class="card mt-3">
        <div class="card-body">
            <h6 class="card-title">Tax Calculation Formula</h6>
            <p class="text-muted">
                <strong>Tax = Base Tax + (Income - Minimum Income) × Excess Rate</strong>
            </p>
            <div class="alert alert-info">
                <strong>Example:</strong> For income of ₱50,000 in bracket ₱33,333-₱66,667 with base tax ₱1,875 and excess rate 20%:<br>
                Tax = ₱1,875 + (₱50,000 - ₱33,333) × 0.20 = ₱1,875 + ₱3,333.40 = ₱5,208.40
            </div>
        </div>
    </div>
</div>
@endsection
