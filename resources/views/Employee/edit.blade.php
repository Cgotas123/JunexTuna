@extends('layouts.app')

@section('content')
    <h1 class="page-title">Edit Employee</h1>

    <div class="card">
        <form action="{{ route('employees.update', $employee->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label>Employee Code</label>
                <input type="text" name="employee_id" class="form-control" value="{{ $employee->employee_id }}" required>
            </div>
            <div class="mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" value="{{ $employee->first_name }}" required>
            </div>
            <div class="mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ $employee->last_name }}" required>
            </div>
            <div class="mb-3">
                <label>Position</label>
                <input type="text" name="position" class="form-control" value="{{ $employee->position }}" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Active" {{ $employee->status == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ $employee->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Hire Date</label>
                <input type="date" name="hire_date" class="form-control" value="{{ $employee->hire_date }}" required>
            </div>
            <div class="mb-3">
                <label>Salary</label>
                <input type="number" name="salary" class="form-control" value="{{ $employee->salary }}" required>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
