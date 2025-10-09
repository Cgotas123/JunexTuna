@extends('Layout.app')

@section('content')
    <h1 class="page-title"><i class="fas fa-user-plus"></i> Create New Employee</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            
            <h2 style="color:#2d3748;margin-bottom:20px;">Personal Information</h2>
            
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                </div>
                <div>
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                </div>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label for="phone">Phone *</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" class="form-control" value="{{ old('address') }}">
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" class="form-control" value="{{ old('city') }}">
                </div>
                <div>
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" class="form-control" value="{{ old('state') }}">
                </div>
                <div>
                    <label for="zip_code">Zip Code</label>
                    <input type="text" id="zip_code" name="zip_code" class="form-control" value="{{ old('zip_code') }}">
                </div>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                </div>
                <div>
                    <label for="hire_date">Hire Date *</label>
                    <input type="date" id="hire_date" name="hire_date" class="form-control" value="{{ old('hire_date') }}" required>
                </div>
            </div>

            <h2 style="color:#2d3748;margin-bottom:20px;margin-top:30px;">Employment Information</h2>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="position">Position *</label>
                    <input type="text" id="position" name="position" class="form-control" value="{{ old('position') }}" required>
                </div>
                <div>
                    <label for="department">Department *</label>
                    <input type="text" id="department" name="department" class="form-control" value="{{ old('department') }}" required>
                </div>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="employment_type">Employment Type *</label>
                    <select id="employment_type" name="employment_type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="full_time" {{ old('employment_type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                        <option value="part_time" {{ old('employment_type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                        <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="temporary" {{ old('employment_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                    </select>
                </div>
                <div>
                    <label for="status">Status *</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="">Select Status</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                    </select>
                </div>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="base_salary">Base Salary *</label>
                    <input type="number" id="base_salary" name="base_salary" class="form-control" step="0.01" min="0" value="{{ old('base_salary') }}" required>
                </div>
                <div>
                    <label for="pay_frequency">Pay Frequency *</label>
                    <select id="pay_frequency" name="pay_frequency" class="form-control" required>
                        <option value="">Select Pay Frequency</option>
                        <option value="monthly" {{ old('pay_frequency') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="bi_weekly" {{ old('pay_frequency') == 'bi_weekly' ? 'selected' : '' }}>Bi-Weekly</option>
                        <option value="weekly" {{ old('pay_frequency') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    </select>
                </div>
            </div>

            <h2 style="color:#2d3748;margin-bottom:20px;margin-top:30px;">Bank & Emergency Information</h2>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="bank_name">Bank Name</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-control" value="{{ old('bank_name') }}">
                </div>
                <div>
                    <label for="bank_account_number">Bank Account Number</label>
                    <input type="text" id="bank_account_number" name="bank_account_number" class="form-control" value="{{ old('bank_account_number') }}">
                </div>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div>
                    <label for="emergency_contact_name">Emergency Contact Name</label>
                    <input type="text" id="emergency_contact_name" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name') }}">
                </div>
                <div>
                    <label for="emergency_contact_phone">Emergency Contact Phone</label>
                    <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone') }}">
                </div>
            </div>

            <div style="margin-top: 20px;">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Create Employee
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Employees
                </a>
            </div>
        </form>
    </div>

    <style>
    .grid {
        display: grid;
    }
    .form-control {
        width: 100%;
        padding: 8px 12px;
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
    </style>
@endsection