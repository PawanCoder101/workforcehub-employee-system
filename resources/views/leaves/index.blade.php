@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Title + Add Button -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-5 gap-3">
        <h2 class="fw-bold mb-0" style="color: var(--text-main);">
            <i class="bi bi-calendar-x text-purple me-3"></i>
            Employee Leaves
        </h2>

        <!-- Add Leave Button with Software Icon Box Style -->
        <a href="{{ route('leaves.create') }}" 
           class="btn btn-purple-active px-3 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-3 text-white text-decoration-none">
            <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                <i class="bi bi-plus-lg"></i>
            </div>
            <span class="pe-2">Add Leave</span>
        </a>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-5 pro-card" style="border-radius: 18px;">
        <div class="card-body p-4">
            <form class="row g-3 align-items-end" method="GET">
                <div class="col-12 col-md-5 col-lg-4">
                    <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">
                        <i class="bi bi-search text-purple me-2"></i> Search Employee
                    </label>
                    <input type="text" name="search" 
                           class="form-control custom-input"
                           placeholder="Search employee..." 
                           value="{{ request('search') }}">
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">Status</label>
                    <select name="status" class="form-select custom-input">
                        <option value="">All Status</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-purple-active w-100 shadow-sm text-white py-2 d-flex align-items-center justify-content-center gap-2">
                        <div class="btn-icon-box" style="width: 26px; height: 26px; font-size: 12px;">
                            <i class="bi bi-funnel"></i>
                        </div>
                        <span>Filter</span>
                    </button>
                </div>

                <div class="col-6 col-md-2">
                    <a href="{{ route('leaves.index') }}" class="btn btn-reset-custom w-100 border-2 py-2 text-center d-flex align-items-center justify-content-center">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Leaves Table Card -->
    <div class="card border-0 shadow-sm overflow-hidden pro-card" style="border-radius: 18px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table custom-table align-middle mb-0">
                    <thead class="sub-header-card">
                        <tr class="small text-uppercase tracking-wider">
                            <th class="ps-4 py-3 text-secondary">Employee</th>
                            <th class="py-3 text-secondary">Type</th>
                            <th class="py-3 text-secondary">From</th>
                            <th class="py-3 text-secondary">To</th>
                            <th class="py-3 text-secondary">Status</th>
                            <th class="text-center py-3 text-secondary">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $leave)
                        <tr>
                            <td class="ps-4 fw-semibold table-text-main">{{ $leave->employee->name }}</td>
                            <td class="table-text-main">{{ $leave->leave_type }}</td>
                            <td class="table-text-muted">{{ $leave->start_date }}</td>
                            <td class="table-text-muted">{{ $leave->end_date }}</td>
                            <td>
                                <span class="badge px-3 py-2 fw-bold
                                    @if($leave->status == 'Pending') bg-warning text-dark
                                    @elseif($leave->status == 'Approved') bg-success text-white
                                    @else bg-danger text-white @endif">
                                    {{ $leave->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <!-- Edit Button -->
                                    <a class="action-icon-btn text-warning" 
                                       href="{{ route('leaves.edit',$leave->id) }}"
                                       data-bs-toggle="tooltip" title="Edit Leave">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('leaves.destroy',$leave->id) }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Delete this leave?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn text-danger border-0 bg-transparent"
                                                data-bs-toggle="tooltip" title="Delete Leave">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 mb-3 d-block text-secondary"></i>
                                <p class="mb-1 table-text-main">No leaves found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($leaves->hasPages())
        <div class="card-footer border-0 py-4 d-flex justify-content-center sub-header-card">
            {{ $leaves->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

</div>
@endsection

@section('styles')
<style>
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

    .custom-input option {
        background-color: var(--bg-card) !important;
        color: var(--text-main) !important;
    }

    .custom-input::placeholder {
        color: var(--text-muted);
    }

    .custom-input:focus {
        border-color: #db2777 !important;
        box-shadow: 0 0 0 0.25rem rgba(219, 39, 119, 0.25) !important;
        color: var(--text-main) !important;
        background-color: var(--bg-sidebar) !important;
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
    .table-text-muted {
        color: var(--text-muted) !important;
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