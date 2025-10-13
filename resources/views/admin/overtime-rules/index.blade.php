@extends('admin.layout.app')

@section('title', 'Overtime Rules Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Overtime Rules Management</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h5 class="card-title">Overtime Rules</h5>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('admin.overtime-rules.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New Rule
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Multiplier</th>
                            <th>Min Hours</th>
                            <th>Max Hours</th>
                            <th>Weekends</th>
                            <th>Holidays</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rules as $rule)
                        <tr>
                            <td>{{ $rule->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ $rule->rule_type_name }}</span>
                            </td>
                            <td>{{ $rule->multiplier }}x</td>
                            <td>{{ $rule->min_hours }}h</td>
                            <td>{{ $rule->max_hours ? $rule->max_hours . 'h' : 'No limit' }}</td>
                            <td>
                                @if($rule->applies_to_weekends)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                @if($rule->applies_to_holidays)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                @if($rule->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.overtime-rules.toggle', $rule) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-{{ $rule->is_active ? 'warning' : 'success' }}">
                                        <i class="fas fa-{{ $rule->is_active ? 'pause' : 'play' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.overtime-rules.edit', $rule) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.overtime-rules.destroy', $rule) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">No overtime rules found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $rules->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
