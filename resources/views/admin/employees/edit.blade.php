@extends('admin.layout.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-edit"></i> Edit Employee - {{ $employee->first_name }} {{ $employee->last_name }}
    </h1>

    <div class="card">
        <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid">
                <!-- Personal Information -->
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
                        Personal Information
                    </h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required>
                        @error('first_name') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Last Name *</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required>
                        @error('last_name') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                        @error('email') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Phone *</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}" required>
                        @error('phone') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Hire Date *</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}" required>
                        @error('hire_date') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                </div>

                <!-- Employment Information -->
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
                        Employment Information
                    </h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Position *</label>
                        <input type="text" name="position" class="form-control" value="{{ old('position', $employee->position) }}" required>
                        @error('position') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Department *</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}" required>
                        @error('department') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Employment Type *</label>
                        <select name="employment_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="full_time" {{ old('employment_type', $employee->employment_type) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ old('employment_type', $employee->employment_type) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ old('employment_type', $employee->employment_type) == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="temporary" {{ old('employment_type', $employee->employment_type) == 'temporary' ? 'selected' : '' }}>Temporary</option>
                        </select>
                        @error('employment_type') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Base Salary *</label>
                        <input type="number" step="0.01" name="base_salary" class="form-control" value="{{ old('base_salary', $employee->base_salary) }}" required>
                        @error('base_salary') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Pay Frequency *</label>
                        <select name="pay_frequency" class="form-control" required>
                            <option value="">Select Frequency</option>
                            <option value="weekly" {{ old('pay_frequency', $employee->pay_frequency) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="bi_weekly" {{ old('pay_frequency', $employee->pay_frequency) == 'bi_weekly' ? 'selected' : '' }}>Bi-Weekly</option>
                            <option value="monthly" {{ old('pay_frequency', $employee->pay_frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                        @error('pay_frequency') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ old('status', $employee->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="terminated" {{ old('status', $employee->status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Employee
                </button>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection