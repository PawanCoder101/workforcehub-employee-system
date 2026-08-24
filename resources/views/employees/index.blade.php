@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-main);">
                <i class="bi bi-people-fill text-purple me-3"></i>
                Employee Directory
            </h2>
            <p class="text-secondary mb-0 small">Manage your team members • {{ $employees->total() }} records</p>
        </div>
        
        <!-- Add Employee Button -->
        <a href="{{ route('employees.create') }}" class="btn btn-purple-active px-3 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-3 text-white text-decoration-none">
            <div class="btn-icon-box">
                <i class="bi bi-plus-lg"></i>
            </div>
            <span class="pe-2">Add Employee</span>
        </a>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 text-success"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Search Form -->
    <form action="{{ route('employees.index') }}" method="GET" class="mb-5">
        <div class="card border-0 shadow-sm pro-card">
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">Search by Name or ID</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0 custom-input-group">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 custom-input"
                                   placeholder="Enter name or employee ID..." value="{{ $search ?? '' }}">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-purple-active w-100 shadow-sm text-white py-2 d-flex align-items-center justify-content-center gap-2">
                            <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 12px;">
                                <i class="bi bi-search"></i>
                            </div>
                            <span>Search</span>
                        </button>
                    </div>
                    <div class="col-12 col-md-3">
                        <a href="{{ route('employees.index') }}" class="btn btn-reset-custom w-100 border-2 py-2 text-center">
                            <i class="bi bi-arrow-repeat me-2"></i> Reset
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Employees Table -->
    <div class="card border-0 shadow-sm overflow-hidden pro-card">
        <div class="card-header border-0 py-4 px-4 d-flex align-items-center justify-content-between sub-header-card">
            <h5 class="mb-0 fw-bold" style="color: var(--text-main);">
                <i class="bi bi-list-ul text-purple me-2"></i>
                Employee Records
            </h5>
            <small class="text-secondary">Showing {{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }}</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table custom-table align-middle mb-0">
                    <thead class="sub-header-card">
                        <tr class="small text-uppercase tracking-wider">
                            <th class="ps-4 py-3 text-secondary">ID</th>
                            <th class="py-3 text-secondary">Photo</th>
                            <th class="py-3 text-secondary">Name</th>
                            <th class="py-3 text-secondary">Email</th>
                            <th class="py-3 text-secondary">Phone</th>
                            <th class="py-3 text-secondary">Department</th>
                            <th class="text-center py-3 text-secondary">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">{{ $employee->id }}</td>
                            <td>
                                @if($employee->photo)
                                    <img src="{{ asset('storage/'.$employee->photo) }}" width="45" height="45" class="rounded-circle border border-2 border-secondary shadow-sm object-fit-cover" alt="{{ $employee->name }}">
                                @else
                                    <div class="avatar bg-purple bg-opacity-20 text-purple rounded-circle d-flex align-items-center justify-content-center"
                                         style="width: 45px; height: 45px; font-weight: 600;">
                                        {{ Str::substr($employee->name, 0, 2) }}
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold text-capitalize table-text-main">{{ $employee->name }}</td>
                            <td class="table-text-muted">{{ $employee->email }}</td>
                            <td class="table-text-muted">{{ $employee->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-purple bg-opacity-20 text-purple px-3 py-2 custom-box-badge">
                                    {{ $employee->department ? $employee->department->name : 'No Department' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <!-- View Button -->
                                    <a href="{{ route('employees.show', $employee->id) }}"
                                       class="action-icon-btn text-primary"
                                       data-bs-toggle="tooltip" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <!-- Edit Button -->
                                    <a href="{{ route('employees.edit', $employee->id) }}"
                                       class="action-icon-btn text-warning"
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <!-- Delete Button -->
                                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="action-icon-btn text-danger border-0 bg-transparent"
                                                data-bs-toggle="tooltip" title="Delete">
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
                                <p class="mb-1 table-text-main">No employees found</p>
                                @if(request()->has('search'))
                                    <small class="text-secondary">Try adjusting your search</small>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($employees->hasPages())
        <div class="card-footer border-0 py-4 d-flex justify-content-center sub-header-card">
            {{ $employees->appends(request()->query())->links('pagination::bootstrap-5') }}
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
        font-size: 15px;
    }

    .btn-purple-active {
        background: var(--primary-gradient);
        border: none;
        border-radius: 16px;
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
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 16px;
    }

    .text-purple {
        color: #db2777;
    }

    .bg-purple {
        background-color: #9333ea !important;
    }

    .pro-card {
        background: var(--bg-card) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .sub-header-card {
        background: var(--bg-card-hover) !important;
        border-bottom: 1px solid var(--border-color) !important;
    }

    .custom-input {
        background-color: var(--bg-sidebar) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 0 10px 10px 0 !important;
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

    .custom-input-group {
        background: var(--bg-sidebar) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 10px 0 0 10px !important;
        border-right: none !important;
        color: var(--text-muted) !important;
    }

    .btn-reset-custom {
        background: transparent;
        color: var(--text-main);
        border-color: var(--border-color);
        border-radius: 12px;
    }
    .btn-reset-custom:hover {
        background: var(--bg-card-hover);
        color: var(--text-main);
        border-color: var(--text-muted);
    }

    /* Fixed Table background and text colors for both Dark and Light modes */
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
    }

    /* Badge & Professional Software-matching Action Icon Buttons */
    .custom-box-badge {
        border-radius: 8px !important;
    }
    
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

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection