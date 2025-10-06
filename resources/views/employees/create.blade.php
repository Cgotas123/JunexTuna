@extends('layout.app') 
@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <h1 class="page-title">
        <i class="fas fa-user-plus"></i> Add New Employee
    </h1>

    <!-- ✅ ADD ERROR DISPLAY SECTION -->
    @if(session('error'))
        <div style="background: #f56565; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}</span>
            <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; color: white; cursor: pointer; font-size: 18px;">×</button>
        </div>
    @endif

    @if(session('success'))
        <div style="background: #48bb78; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fas fa-check-circle"></i> {{ session('success') }}</span>
            <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; color: white; cursor: pointer; font-size: 18px;">×</button>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            
            <div class="grid">
                <!-- Personal Information -->
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
                        Personal Information
                    </h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        @error('first_name') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Last Name *</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        @error('last_name') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        @error('phone') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                </div>

                <!-- Employment Information -->
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 20px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
                        Employment Information
                    </h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Position *</label>
                        <input type="text" name="position" class="form-control" value="{{ old('position') }}" required>
                        @error('position') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Department *</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department') }}" required>
                        @error('department') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Employment Type *</label>
                        <select name="employment_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="full_time" {{ old('employment_type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ old('employment_type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="temporary" {{ old('employment_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                        </select>
                        @error('employment_type') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Hire Date *</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}" required>
                        @error('hire_date') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Base Salary *</label>
                        <input type="number" step="0.01" name="base_salary" class="form-control" value="{{ old('base_salary') }}" required>
                        @error('base_salary') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Pay Frequency *</label>
                        <select name="pay_frequency" class="form-control" required>
                            <option value="">Select Frequency</option>
                            <option value="weekly" {{ old('pay_frequency') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="bi_weekly" {{ old('pay_frequency') == 'bi_weekly' ? 'selected' : '' }}>Bi-Weekly</option>
                            <option value="monthly" {{ old('pay_frequency') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                        @error('pay_frequency') <small style="color: #f56565;">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Create Employee
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection