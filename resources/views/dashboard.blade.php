@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Header Section -->
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1 d-flex align-items-center gap-2" style="color: var(--text-main);">
                <i class="bi bi-speedometer2 text-purple fs-4"></i>
                Dashboard Overview
            </h2>
            <p class="text-secondary small mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong> • {{ now()->format('l, F j, Y') }}</p>
        </div>
        <span class="badge bg-purple px-3 py-2 rounded-pill text-white fw-semibold small">
            <i class="bi bi-broadcast me-1"></i> Live Data
        </span>
    </div>

    <!-- ================= STATS SECTION ================= -->
    <div class="mb-4">
        <div class="section-header mb-3">
            <h6 class="text-uppercase text-secondary fw-bold small tracking-wider mb-0">
                <i class="bi bi-graph-up me-2 text-purple"></i>System Analytics & Counters
            </h6>
        </div>
        <div class="row g-3">
            @php
                $stats = [
                    ['title' => 'Total Employees', 'value' => $totalEmployees, 'icon' => 'bi-people-fill', 'color' => 'text-primary'],
                    ['title' => 'Total Leaves', 'value' => $totalLeaves, 'icon' => 'bi-calendar-event', 'color' => 'text-warning'],
                    ['title' => 'Pending Leaves', 'value' => $pendingLeaves, 'icon' => 'bi-hourglass-split', 'color' => 'text-danger'],
                    ['title' => 'Approved Leaves', 'value' => $approvedLeaves, 'icon' => 'bi-check-circle-fill', 'color' => 'text-success'],
                ];
            @endphp

            @foreach($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 hover-lift pro-card">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="p-2 rounded-3 bg-purple bg-opacity-10 {{ $stat['color'] }}">
                                <i class="bi {{ $stat['icon'] }} fs-5"></i>
                            </div>
                            <small class="text-success fw-medium" style="font-size: 11px;"><i class="bi bi-graph-up-arrow me-1"></i> +5%</small>
                        </div>
                        <h4 class="fw-bold mb-1 fs-3" style="color: var(--text-main);">{{ $stat['value'] }}</h4>
                        <p class="text-secondary small mb-0" style="font-size: 12px;">{{ $stat['title'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ================= ATTENDANCE SECTION ================= -->
    <div class="mb-4">
        <div class="section-header mb-3">
            <h6 class="text-uppercase text-secondary fw-bold small tracking-wider mb-0">
                <i class="bi bi-calendar-check me-2 text-purple"></i>Attendance Monitoring
            </h6>
        </div>
        <div class="row g-3">
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-sm h-100 hover-lift pro-card">
                    <div class="card-header border-0 py-3 px-4 d-flex align-items-center justify-content-between sub-header-card">
                        <h6 class="fw-bold mb-0" style="color: var(--text-main);">Today's Attendance</h6>
                        <small class="text-secondary" style="font-size: 11px;">{{ now()->format('d M Y') }}</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table custom-table table-hover mb-0 align-middle">
                                <tbody>
                                    @forelse($todayAttendance as $att)
                                    <tr>
                                        <td class="py-2.5 px-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-purple bg-opacity-20 text-purple rounded-circle d-flex align-items-center justify-content-center fw-semibold small" style="width: 38px; height: 38px;">
                                                    {{ Str::upper(Str::substr($att->employee->name, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-semibold small" style="color: var(--text-main);">{{ $att->employee->name }}</div>
                                                    <small class="text-secondary" style="font-size: 11px;">{{ $att->employee->department->name ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <span class="badge rounded-pill px-3 py-1.5 fs-7 fw-bold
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
                                        <td class="text-center py-4 text-secondary small" colspan="2">
                                            No attendance recorded today
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Summary -->
            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-sm h-100 hover-lift pro-card">
                    <div class="card-header border-0 py-3 px-4 sub-header-card">
                        <h6 class="fw-bold mb-0" style="color: var(--text-main);">Today's Summary</h6>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center p-4">
                        <div class="row text-center g-3">
                            <div class="col-6">
                                <div class="p-3 rounded-3 inner-box">
                                    <h4 class="fw-bold text-success mb-1 fs-4">{{ $todayPresent }}</h4>
                                    <p class="text-secondary small mb-0" style="font-size: 11px;">Present</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3 inner-box">
                                    <h4 class="fw-bold text-danger mb-1 fs-4">{{ $todayAbsent }}</h4>
                                    <p class="text-secondary small mb-0" style="font-size: 11px;">Absent</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3 inner-box">
                                    <h4 class="fw-bold text-primary mb-1 fs-4">{{ $todayLeave }}</h4>
                                    <p class="text-secondary small mb-0" style="font-size: 11px;">On Leave</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3 inner-box">
                                    <h4 class="fw-bold text-warning mb-1 fs-4">{{ $todayHalfDay }}</h4>
                                    <p class="text-secondary small mb-0" style="font-size: 11px;">Half Day</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= LEAVE & SALARY SECTION ================= -->
    <div class="mb-4">
        <div class="section-header mb-3">
            <h6 class="text-uppercase text-secondary fw-bold small tracking-wider mb-0">
                <i class="bi bi-calendar-event me-2 text-purple"></i>Leaves & Financials
            </h6>
        </div>
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100 hover-lift pro-card">
                    <div class="card-header border-0 py-3 px-4 sub-header-card">
                        <h6 class="fw-bold mb-0" style="color: var(--text-main);">Recent Leave Applications</h6>
                    </div>
                    <div class="card-body px-4 py-2">
                        @forelse($recentLeaves as $leave)
                        <div class="d-flex align-items-center justify-content-between py-2.5 border-bottom border-secondary border-opacity-10">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-20 text-warning rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-calendar-x small"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold small" style="color: var(--text-main);">{{ $leave->employee->name }}</div>
                                    <small class="text-secondary" style="font-size: 11px;">{{ $leave->leave_type }} • {{ $leave->start_date }} to {{ $leave->end_date }}</small>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-3 py-1 fs-7
                                @if($leave->status == 'Pending') bg-warning text-dark
                                @elseif($leave->status == 'Approved') bg-success text-white
                                @else bg-danger text-white @endif">
                                {{ $leave->status }}
                            </span>
                        </div>
                        @empty
                        <p class="text-center text-secondary py-4 mb-0 small">No recent leave applications</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Salary Card with proper light/dark mode support -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm h-100 text-center hover-lift salary-card">
                    <div class="card-body d-flex flex-column justify-content-center py-4 px-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle p-3 mx-auto mb-2 salary-icon-box" style="width: 50px; height: 50px;">
                            <i class="bi bi-currency-rupee fs-4"></i>
                        </div>
                        <h3 class="fw-bold mb-1 fs-3 salary-text-val">₹{{ number_format($totalSalary) }}</h3>
                        <p class="mb-0 opacity-75 small salary-text-lbl" style="font-size: 12px;">Total Salary Paid</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= DEPARTMENTS SECTION ================= -->
    <div class="mb-3">
        <div class="section-header mb-3">
            <h6 class="text-uppercase text-secondary fw-bold small tracking-wider mb-0">
                <i class="bi bi-building me-2 text-purple"></i>Organization Structure
            </h6>
        </div>
        <div class="card border-0 shadow-sm pro-card">
            <div class="card-header border-0 py-3 px-4 sub-header-card">
                <h6 class="fw-bold mb-0" style="color: var(--text-main);">Departments ({{ $totalDepartments }})</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2">
                    @foreach($latestDepartments as $dept)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="text-center p-3 rounded-3 hover-lift inner-box">
                            <i class="bi bi-building fs-5 text-purple mb-1 d-block"></i>
                            <p class="fw-medium mb-0 small text-truncate" style="color: var(--text-main);">{{ $dept->name }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('styles')
<style>
    .hover-lift {
        transition: all 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
    }
    
    .pro-card {
        border-radius: 14px;
        background: var(--bg-card) !important;
        border: 1px solid var(--border-color) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .sub-header-card {
        background: var(--bg-card-hover) !important;
        border-bottom: 1px solid var(--border-color) !important;
    }

    .inner-box {
        background: var(--bg-sidebar) !important;
        border: 1px solid var(--border-color) !important;
    }

    /* Salary Card Dynamic Styling for Light/Dark mode */
    .salary-card {
        background: linear-gradient(135deg, #a855f7, #ec4899) !important;
        color: white !important;
    }
    .salary-icon-box {
        background: rgba(255, 255, 255, 0.15) !important;
        color: white;
    }
    .salary-text-val, .salary-text-lbl {
        color: white !important;
    }

    /* Light mode specific adjustment for salary card so it looks professional and readable */
    body.light-theme .salary-card {
        background: var(--bg-card) !important;
        border: 1px solid var(--border-color) !important;
    }
    body.light-theme .salary-card .salary-icon-box {
        background: rgba(168, 85, 247, 0.1) !important;
        color: #a855f7 !important;
    }
    body.light-theme .salary-card .salary-text-val {
        color: var(--text-main) !important;
    }
    body.light-theme .salary-card .salary-text-lbl {
        color: var(--text-muted) !important;
    }

    .section-header {
        border-left: 3px solid #a855f7;
        padding-left: 10px;
    }

    .btn-purple {
        background: linear-gradient(135deg, #a855f7, #ec4899);
        border: none;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(217, 70, 239, 0.3);
        transition: 0.2s;
    }
    .btn-purple:hover {
        opacity: 0.9;
        color: white;
    }
    .text-purple {
        color: #d946ef;
    }
    .bg-purple {
        background-color: #a855f7 !important;
    }
    
    .custom-table {
        color: var(--text-main) !important;
        background-color: transparent !important;
    }
    .custom-table tbody tr {
        border-bottom: 1px solid var(--border-color);
    }
    .custom-table tbody tr:hover {
        background-color: var(--bg-card-hover) !important;
    }
</style>
@endsection