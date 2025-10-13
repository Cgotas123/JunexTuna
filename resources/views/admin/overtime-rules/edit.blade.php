@extends('admin.layout.app')

@section('title', 'Edit Overtime Rule')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Edit Overtime Rule</h4>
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
            <form action="{{ route('admin.overtime-rules.update', $overtimeRule) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Rule Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $overtimeRule->name) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="rule_type" class="form-label">Rule Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="rule_type" name="rule_type" required>
                                <option value="">Select Rule Type</option>
                                @foreach(\App\Models\OvertimeRule::getRuleTypes() as $key => $name)
                                    <option value="{{ $key }}" {{ old('rule_type', $overtimeRule->rule_type) == $key ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="multiplier" class="form-label">Pay Multiplier <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="multiplier" name="multiplier" step="0.01" min="1" max="5" value="{{ old('multiplier', $overtimeRule->multiplier) }}" required>
                            <small class="form-text text-muted">e.g., 1.25 for 25% premium</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="min_hours" class="form-label">Minimum Hours <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="min_hours" name="min_hours" step="0.01" min="0" value="{{ old('min_hours', $overtimeRule->min_hours) }}" required>
                            <small class="form-text text-muted">Hours required to qualify for this rule</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="max_hours" class="form-label">Maximum Hours</label>
                            <input type="number" class="form-control" id="max_hours" name="max_hours" step="0.01" min="0" value="{{ old('max_hours', $overtimeRule->max_hours) }}">
                            <small class="form-text text-muted">Leave empty for no limit</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="applies_to_weekends" name="applies_to_weekends" value="1" {{ old('applies_to_weekends', $overtimeRule->applies_to_weekends) ? 'checked' : '' }}>
                                <label class="form-check-label" for="applies_to_weekends">
                                    Applies to Weekends
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="applies_to_holidays" name="applies_to_holidays" value="1" {{ old('applies_to_holidays', $overtimeRule->applies_to_holidays) ? 'checked' : '' }}>
                                <label class="form-check-label" for="applies_to_holidays">
                                    Applies to Holidays
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $overtimeRule->is_active) ? 'checked' : '' }}>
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
                            <i class="fas fa-save me-2"></i>Update Rule
                        </button>
                        <a href="{{ route('admin.overtime-rules.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
