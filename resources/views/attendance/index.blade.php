@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-main);">
                <i class="bi bi-calendar-check text-purple me-3"></i>
                Employee Attendance
            </h2>
            <p class="text-secondary mb-0">Track daily attendance records • {{ $attendances->total() }} entries</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('attendance.create') }}" 
               class="btn btn-purple-active px-4 py-2 shadow-sm d-inline-flex align-items-center gap-3 text-white text-decoration-none">
                <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <span>Mark Attendance</span>
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-5 pro-card" style="border-radius: 18px;">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-5 col-lg-4">
                    <label class="form-label fw-medium mb-2 small" style="color: var(--text-main);">
                        <i class="bi bi-calendar3 text-purple me-2"></i> Select Date
                    </label>
                    <input type="date" name="date" value="{{ $date }}" 
                           class="form-control form-control-lg custom-input">
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <button type="submit" class="btn btn-purple-active w-100 shadow-sm text-white py-2 d-flex align-items-center justify-content-center gap-2">
                        <div class="btn-icon-box" style="width: 26px; height: 26px; font-size: 12px;">
                            <i class="bi bi-funnel"></i>
                        </div>
                        <span>Apply Filter</span>
                    </button>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <a href="{{ route('attendance.index') }}" 
                       class="btn btn-reset-custom w-100 border-2 py-2 text-center d-flex align-items-center justify-content-center">
                        <i class="bi bi-arrow-counterclockwise me-2"></i> Clear Filter
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Table Card -->
    <div class="card border-0 shadow-sm overflow-hidden pro-card" style="border-radius: 18px;">
        <div class="card-header border-0 py-4 px-4 d-flex align-items-center justify-content-between sub-header-card">
            <h5 class="mb-0 fw-bold" style="color: var(--text-main);">
                <i class="bi bi-list-check text-purple me-2"></i>
                Attendance Records
            </h5>
            @if($date)
                <span class="badge bg-purple fs-6 rounded-pill px-3 text-white">
                    {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                </span>
            @else
                <small class="text-secondary">All Dates</small>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table custom-table align-middle mb-0">
                    <thead class="sub-header-card">
                        <tr class="small text-uppercase tracking-wider">
                            <th class="ps-4 py-3 text-secondary">Employee</th>
                            <th class="py-3 text-secondary">Date</th>
                            <th class="text-center py-3 text-secondary">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-purple bg-opacity-20 text-purple rounded-circle d-flex align-items-center justify-content-center fw-semibold"
                                         style="width: 40px; height: 40px;">
                                        {{ Str::substr($att->employee->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold table-text-main">{{ $att->employee->name }}</div>
                                        <small class="text-secondary">{{ $att->employee->department->name ?? 'N/A' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium table-text-main">
                                    {{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}
                                </span>
                                <br>
                                <small class="text-secondary">{{ \Carbon\Carbon::parse($att->date)->format('l') }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge px-4 py-2 fs-7 fw-bold
                                    @if($att->status == 'Present') bg-success text-white
                                    @elseif($att->status == 'Absent') bg-danger text-white
                                    @elseif($att->status == 'Leave') bg-warning text-dark
                                    @elseif($att->status == 'Half Day') bg-info text-dark
                                    @else bg-secondary text-white @endif">
                                    {{ $att->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 mb-3 d-block text-secondary"></i>
                                <p class="mb-1 table-text-main">No attendance records found</p>
                                @if($date)
                                    <small class="text-secondary">Try selecting a different date</small>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($attendances->hasPages())
        <div class="card-footer border-0 py-4 d-flex justify-content-center sub-header-card">
            {{ $attendances->appends(request()->query())->links('pagination::bootstrap-5') }}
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
</style>

@endsection