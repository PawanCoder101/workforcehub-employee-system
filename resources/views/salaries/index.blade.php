@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-main);">
                <i class="bi bi-cash-stack text-purple me-3"></i>
                Employee Salary List
            </h2>
            <p class="text-secondary mb-0">Manage monthly salary records • {{ $salaries->total() }} entries</p>
        </div>

        <!-- Add Salary Button with Software Icon Box Style -->
        <a href="{{ route('salaries.create') }}" 
           class="btn btn-purple-active px-3 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-3 text-white text-decoration-none">
            <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                <i class="bi bi-plus-lg"></i>
            </div>
            <span class="pe-2">Add Salary</span>
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-5 pro-card" style="border-radius: 18px;">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">
                        <i class="bi bi-search text-purple me-2"></i> Employee Name
                    </label>
                    <input type="text" name="search" class="form-control custom-input"
                           placeholder="Search employee..." value="{{ request('search') }}">
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">Month</label>
                    <select name="month" class="form-select custom-input">
                        <option value="">All Months</option>
                        @for($m=1; $m<=12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">Year</label>
                    <select name="year" class="form-select custom-input">
                        <option value="">All Years</option>
                        @for($y=2023; $y<=2030; $y++)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-12 col-md-3 col-lg-2">
                    <button type="submit" class="btn btn-purple-active w-100 shadow-sm text-white py-2 d-flex align-items-center justify-content-center gap-2">
                        <div class="btn-icon-box" style="width: 26px; height: 26px; font-size: 12px;">
                            <i class="bi bi-funnel"></i>
                        </div>
                        <span>Filter</span>
                    </button>
                </div>

                <div class="col-12 col-md-3 col-lg-2">
                    <a href="{{ route('salaries.index') }}" 
                       class="btn btn-reset-custom w-100 border-2 py-2 text-center d-flex align-items-center justify-content-center">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Salary Table Card -->
    <div class="card border-0 shadow-sm overflow-hidden pro-card" style="border-radius: 18px;">
        <div class="card-header border-0 py-4 px-4 d-flex align-items-center justify-content-between sub-header-card">
            <h5 class="mb-0 fw-bold" style="color: var(--text-main);">
                <i class="bi bi-list-check text-purple me-2"></i>
                Salary Records
            </h5>
            @if(request()->filled('search') || request()->filled('month') || request()->filled('year'))
                <span class="badge bg-purple fs-6 rounded-pill px-3 text-white">Filtered Results</span>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table custom-table align-middle mb-0">
                    <thead class="sub-header-card">
                        <tr class="small text-uppercase tracking-wider">
                            <th class="ps-4 py-3 text-secondary">ID</th>
                            <th class="py-3 text-secondary">Employee</th>
                            <th class="py-3 text-secondary">Month</th>
                            <th class="py-3 text-secondary">Year</th>
                            <th class="py-3 text-secondary">Amount</th>
                            <th class="py-3 text-secondary">Status</th>
                            <th class="text-center py-3 text-secondary">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salaries as $salary)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">#{{ $salary->id }}</td>
                            <td class="fw-semibold table-text-main">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-purple bg-opacity-20 text-purple rounded-circle d-flex align-items-center justify-content-center fw-semibold"
                                         style="width: 40px; height: 40px;">
                                        {{ Str::substr($salary->employee->name, 0, 2) }}
                                    </div>
                                    {{ $salary->employee->name }}
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium table-text-main">
                                    {{ \Carbon\Carbon::create()->month($salary->month)->format('F') }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $salary->year }}</td>
                            <td class="text-success fw-bold">₹ {{ number_format($salary->amount, 2) }}</td>
                            <td>
                                <span class="badge px-4 py-2 fs-7 fw-bold
                                    @if($salary->status == 'Paid') bg-success text-white
                                    @elseif($salary->status == 'Pending') bg-warning text-dark
                                    @else bg-danger text-white @endif">
                                    {{ $salary->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('salaries.edit', $salary->id) }}"
                                       class="action-icon-btn text-warning"
                                       data-bs-toggle="tooltip" title="Edit Salary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('salaries.destroy', $salary->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this salary record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="action-icon-btn text-danger border-0 bg-transparent"
                                                data-bs-toggle="tooltip" title="Delete Salary">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 mb-3 d-block text-secondary"></i>
                                <p class="mb-1 table-text-main">No salary records found</p>
                                @if(request()->hasAny(['search', 'month', 'year']))
                                    <small class="text-secondary">Try adjusting your filters</small>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($salaries->hasPages())
        <div class="card-footer border-0 py-4 d-flex justify-content-center sub-header-card">
            {{ $salaries->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

</div>
@endsection

@section('styles')
<style>
    .avatar {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 14px;
    }

    .btn-purple-active {
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(147, 51, 234, 0.3);
        transition: 0.2s;
    }
    .btn-purple-active:hover {
        opacity: 0.9;
        color: white;
    }
    .btn-icon-box {
        width: 34px;
        height: 34px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 15px;
    }

    .text-purple {
        color: #db2777;
    }

    .bg-purple {
        background-color: #9333ea !important;
    }

    /* Pro Card Theme Integration */
    .pro-card {
        background: var(--bg-card) !important;
        border: 1px solid var(--border-color) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }
    .sub-header-card {
        background: var(--bg-card-hover) !important;
        border-bottom: 1px solid var(--border-color) !important;
    }

    .custom-input {
        background-color: var(--bg-sidebar) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 12px !important;
        color: var(--text-main) !important;
        font-size: 14px;
        padding: 10px 16px;
    }

    .custom-input::placeholder {
        color: var(--text-muted);
    }

    .custom-input:focus {
        border-color: #db2777 !important;
        box-shadow: 0 0 0 0.25rem rgba(219, 39, 119, 0.25) !important;
    }

    .btn-reset-custom {
        background: transparent;
        color: var(--text-main);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        transition: 0.2s;
    }
    .btn-reset-custom:hover {
        background: var(--bg-card-hover);
        color: var(--text-main);
        border-color: var(--text-muted);
    }

    /* Table Fix: Completely transparent and dynamic text color for both Dark and Light modes */
    .custom-table {
        background-color: transparent !important;
        color: var(--text-main) !important;
    }
    .custom-table tr, .custom-table td, .custom-table th {
        background-color: transparent !important;
    }
    .table-text-main {
        color: var(--text-main) !important;
    }
    .custom-table tbody tr {
        border-bottom: 1px solid var(--border-color);
    }
    .custom-table tbody tr:hover {
        background-color: var(--bg-card-hover) !important;
    }
    .custom-table > :not(caption) > * > * {
        border-bottom-color: var(--border-color);
        color: var(--text-main);
        background-color: transparent !important;
    }

    /* Software-matching Action Icon Buttons */
    .action-icon-btn {
        width: 36px;
        height: 36px;
        background: var(--bg-sidebar);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .action-icon-btn:hover {
        background: var(--bg-card-hover);
        transform: translateY(-2px);
    }
</style>
@endsection