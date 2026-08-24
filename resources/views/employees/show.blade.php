@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <!-- Optimized width for laptop and mobile balance -->
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">

            <!-- Main Card -->
            <div class="card border-0 shadow-lg pro-card" style="border-radius: 20px; overflow: hidden;">
                
                <!-- Header with Photo & Name -->
                <div class="card-header text-center py-4 position-relative sub-header-card" style="border-bottom: 1px solid var(--border-color);">
                    <div class="position-absolute top-0 end-0 p-3">
                        <a href="{{ route('employees.index') }}" 
                           class="btn btn-reset-custom btn-sm rounded-pill shadow-sm px-3 d-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>

                    <!-- Employee Photo -->
                    <div class="d-inline-block position-relative">
                        @if($employee->photo)
                            <img src="{{ asset('storage/'.$employee->photo) }}"
                                 class="rounded-circle shadow-lg border border-3 border-secondary"
                                 width="90" height="90" style="object-fit: cover;">
                        @else
                            <div class="bg-purple text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg border border-3 border-secondary fw-bold fs-3"
                                 style="width: 90px; height: 90px;">
                                {{ Str::substr($employee->name, 0, 2) }}
                            </div>
                        @endif
                        <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-2 border-dark"
                             style="width: 28px; height: 28px;">
                            <i class="bi bi-check-lg text-white position-absolute top-50 start-50 translate-middle small"></i>
                        </div>
                    </div>

                    <h4 class="mt-3 fw-bold mb-1" style="color: var(--text-main);">{{ $employee->name }}</h4>
                    <p class="mb-0 text-secondary small">
                        <i class="bi bi-building text-purple me-1"></i>
                        {{ $employee->department->name ?? 'No Department Assigned' }}
                    </p>
                </div>

                <!-- Details Body -->
                <div class="card-body p-4 p-md-4 card-body-custom">
                    <div class="row g-3">
                        <div class="col-12 mb-1">
                            <h6 class="fw-bold small text-uppercase tracking-wider" style="color: var(--text-main);">
                                <i class="bi bi-person-badge text-purple me-2"></i>
                                Employee Information
                            </h6>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 inner-box h-100">
                                <div class="icon-circle bg-purple bg-opacity-20 text-purple">
                                    <i class="bi bi-hash fs-6"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <small class="text-secondary d-block" style="font-size: 11px;">Employee ID</small>
                                    <strong class="small text-break" style="color: var(--text-main);">#{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 inner-box h-100">
                                <div class="icon-circle bg-info bg-opacity-20 text-info">
                                    <i class="bi bi-envelope fs-6"></i>
                                </div>
                                <div class="overflow-hidden w-100">
                                    <small class="text-secondary d-block" style="font-size: 11px;">Email Address</small>
                                    <strong class="small text-break d-block" style="color: var(--text-main); word-break: break-all;" title="{{ $employee->email }}">{{ $employee->email }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 inner-box h-100">
                                <div class="icon-circle bg-success bg-opacity-20 text-success">
                                    <i class="bi bi-telephone fs-6"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <small class="text-secondary d-block" style="font-size: 11px;">Phone Number</small>
                                    <strong class="small text-break" style="color: var(--text-main);">{{ $employee->phone ?? 'Not Provided' }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 inner-box h-100">
                                <div class="icon-circle bg-warning bg-opacity-20 text-warning">
                                    <i class="bi bi-calendar-check fs-6"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <small class="text-secondary d-block" style="font-size: 11px;">Joined On</small>
                                    <strong class="small text-break" style="color: var(--text-main);">{{ $employee->created_at->format('d M Y') }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 inner-box">
                                <div class="icon-circle bg-secondary bg-opacity-20 text-secondary">
                                    <i class="bi bi-clock-history fs-6"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <small class="text-secondary d-block" style="font-size: 11px;">Last Updated</small>
                                    <strong class="small text-break" style="color: var(--text-main);">{{ $employee->updated_at->diffForHumans() }}</strong>
                                    <small class="text-secondary d-block" style="font-size: 10px;">{{ $employee->updated_at->format('d M Y, h:i A') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons matching software design style -->
                    <div class="mt-4 d-flex flex-column flex-sm-row gap-2">
                        <a href="{{ route('employees.edit', $employee->id) }}"
                           class="btn btn-purple-active px-4 shadow-sm flex-fill text-white py-2 d-flex align-items-center justify-content-center gap-2 text-decoration-none">
                            <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <span>Edit Profile</span>
                        </a>
                        <a href="{{ route('employees.index') }}"
                           class="btn btn-reset-custom px-4 flex-fill py-2 text-center d-flex align-items-center justify-content-center">
                            <i class="bi bi-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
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
    }
    .sub-header-card {
        background: var(--bg-card-hover) !important;
    }
    .card-body-custom {
        background: var(--bg-card) !important;
    }
    .inner-box {
        background: var(--bg-sidebar) !important;
        border: 1px solid var(--border-color) !important;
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

    .btn:hover {
        transform: translateY(-2px);
    }
</style>
@endsection