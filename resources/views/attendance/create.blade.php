@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <!-- Optimized width for perfect laptop and mobile alignment -->
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">

            <!-- Main Card Container -->
            <div class="card border-0 shadow-lg pro-card" style="border-radius: 18px; overflow: hidden;">
                
                <!-- Header -->
                <div class="card-header text-center py-4 px-3 sub-header-card" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-inline-flex align-items-center justify-content-center bg-purple bg-opacity-10 rounded-circle p-3 mb-2 text-purple">
                        <i class="bi bi-calendar-check-fill fs-3"></i>
                    </div>
                    <h4 class="mb-0 fw-bold fs-4" style="color: var(--text-main);">Mark Attendance</h4>
                    <p class="text-secondary small mt-1 mb-0">Record daily attendance for team members</p>
                </div>

                <!-- Body -->
                <div class="card-body p-3 p-md-4 card-body-custom">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-3 py-2 small" role="alert">
                            <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the errors below.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('attendance.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Employee Select -->
                            <div class="col-12">
                                <label for="employee_id" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-person-badge text-purple me-1"></i> Employee <span class="text-danger">*</span>
                                </label>
                                <select name="employee_id" id="employee_id" 
                                        class="form-select custom-input @error('employee_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->name }} 
                                            @if($emp->department)
                                                — {{ $emp->department->name }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date & Status in 2 Columns on Laptop / 1 on Mobile -->
                            <div class="col-12 col-md-6">
                                <label for="date" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-calendar3 text-purple me-1"></i> Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="date" id="date"
                                       class="form-control custom-input @error('date') is-invalid @enderror"
                                       value="{{ old('date', today()->format('Y-m-d')) }}" 
                                       max="{{ today()->format('Y-m-d') }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-secondary d-block mt-1" style="font-size: 11px;">Default: Today</small>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="status" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-clock-history text-purple me-1"></i> Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status" 
                                        class="form-select custom-input @error('status') is-invalid @enderror" 
                                        required>
                                    <option value="">Choose Status</option>
                                    <option value="Present" {{ old('status') == 'Present' ? 'selected' : '' }}>Present</option>
                                    <option value="Absent" {{ old('status') == 'Absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="Leave" {{ old('status') == 'Leave' ? 'selected' : '' }}>On Leave</option>
                                    <option value="Half Day" {{ old('status') == 'Half Day' ? 'selected' : '' }}>Half Day</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-2">
                            <button type="submit" class="btn btn-purple-active px-4 shadow-sm flex-fill text-white py-2 d-flex align-items-center justify-content-center gap-2 text-decoration-none">
                                <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                                    <i class="bi bi-check2"></i>
                                </div>
                                <span>Save Attendance</span>
                            </button>
                            <a href="{{ route('attendance.index') }}" 
                               class="btn btn-reset-custom px-4 flex-fill py-2 text-center d-flex align-items-center justify-content-center">
                                <i class="bi bi-x-circle me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const empSelect = document.querySelector('select[name="employee_id"]');
        if(empSelect) {
            empSelect.focus();
        }
    });
</script>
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

    .custom-input {
        background-color: var(--bg-sidebar) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 10px !important;
        color: var(--text-main) !important;
        font-size: 14px;
        padding: 10px 14px;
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
</style>
@endsection