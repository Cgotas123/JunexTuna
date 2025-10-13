@extends('admin.layout.app')

@section('title', 'Tax Tables Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Tax Tables Management</h4>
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
                <div class="col-md-4">
                    <h5 class="card-title">Tax Brackets</h5>
                </div>
                <div class="col-md-4">
                    <form method="GET" action="{{ route('admin.tax-tables.index') }}">
                        <select name="year" class="form-control" onchange="this.form.submit()">
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" class="btn btn-info me-2" data-bs-toggle="modal" data-bs-target="#copyYearModal">
                        <i class="fas fa-copy me-2"></i>Copy Year
                    </button>
                    <a href="{{ route('admin.tax-tables.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Tax Bracket
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Income Range</th>
                            <th>Tax Rate</th>
                            <th>Base Tax</th>
                            <th>Excess Rate</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($taxBrackets as $bracket)
                        <tr>
                            <td>{{ $bracket->formatted_bracket }}</td>
                            <td>{{ number_format($bracket->tax_rate * 100, 2) }}%</td>
                            <td>₱{{ number_format($bracket->base_tax, 2) }}</td>
                            <td>{{ number_format($bracket->excess_rate * 100, 2) }}%</td>
                            <td>{{ $bracket->description }}</td>
                            <td>
                                @if($bracket->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.tax-tables.edit', $bracket) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.tax-tables.destroy', $bracket) }}" method="POST" class="d-inline">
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
                            <td colspan="7" class="text-center">No tax brackets found for {{ $selectedYear }}.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $taxBrackets->appends(['year' => $selectedYear])->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Copy Year Modal -->
<div class="modal fade" id="copyYearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Copy Tax Brackets</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.tax-tables.copy-year') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="from_year" class="form-label">Copy From Year</label>
                        <select class="form-control" id="from_year" name="from_year" required>
                            @foreach($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="to_year" class="form-label">Copy To Year</label>
                        <input type="number" class="form-control" id="to_year" name="to_year" min="2020" max="2030" required>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This will replace all existing tax brackets for the target year.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Copy Brackets</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
