@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <!-- Width adjust kiya taki laptop pe zyada lamba/bada na lage -->
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">

            <!-- Main Card -->
            <div class="card border-0 shadow-lg pro-card" style="border-radius: 18px; overflow: hidden;">
                
                <!-- Header (Compact & Matching Dark Theme) -->
                <div class="card-header text-center py-4 px-3 sub-header-card position-relative" style="border-bottom: 1px solid var(--border-color);">
                    <div class="position-absolute top-0 end-0 p-3">
                        <a href="{{ route('leaves.index') }}" 
                           class="btn btn-reset-custom btn-sm rounded-pill px-3 py-1 shadow-sm d-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                    <div class="d-inline-flex align-items-center justify-content-center bg-purple bg-opacity-10 rounded-circle p-3 mb-2 text-purple">
                        <i class="bi bi-calendar-x fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1 fs-4" style="color: var(--text-main);">Edit Leave</h4>
                    <p class="mb-0 text-secondary small mt-1">Update leave application for {{ $leave->employee->name }}</p>
                </div>

                <!-- Body -->
                <div class="card-body p-3 p-md-4 card-body-custom">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-3 py-2 small" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the errors below.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('leaves.update', $leave->id) }}">
                        @csrf 
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Employee Selection -->
                            <div class="col-12">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-person-badge text-purple me-1"></i> Employee <span class="text-danger">*</span>
                                </label>
                                <select name="employee_id" class="form-select custom-input @error('employee_id') is-invalid @enderror" required>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ $emp->id == $leave->employee_id ? 'selected' : '' }}>
                                            {{ $emp->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Start Date & End Date in 2 Columns on Laptop / 1 on Mobile -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-calendar3 text-purple me-1"></i> Start Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="start_date" 
                                       value="{{ $leave->start_date }}" 
                                       class="form-control custom-input @error('start_date') is-invalid @enderror" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-calendar-check text-purple me-1"></i> End Date <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="end_date" 
                                       value="{{ $leave->end_date }}" 
                                       class="form-control custom-input @error('end_date') is-invalid @enderror" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Leave Type -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-tag text-purple me-1"></i> Leave Type <span class="text-danger">*</span>
                                </label>
                                <select name="leave_type" class="form-select custom-input @error('leave_type') is-invalid @enderror" required>
                                    <option value="Sick" {{ $leave->leave_type == 'Sick' ? 'selected' : '' }}>Sick</option>
                                    <option value="Casual" {{ $leave->leave_type == 'Casual' ? 'selected' : '' }}>Casual</option>
                                    <option value="Unpaid" {{ $leave->leave_type == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                                </select>
                                @error('leave_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-patch-check text-purple me-1"></i> Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select custom-input @error('status') is-invalid @enderror" required>
                                    <option value="Pending" {{ $leave->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Approved" {{ $leave->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="Rejected" {{ $leave->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Reason -->
                            <div class="col-12">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-chat-dots text-purple me-1"></i> Reason
                                </label>
                                <textarea name="reason" class="form-control custom-input @error('reason') is-invalid @enderror" rows="2" 
                                          placeholder="Optional reason...">{{ $leave->reason }}</textarea>
                                @error('reason')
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
                                <span>Update Leave</span>
                            </button>
                            <a href="{{ route('leaves.index') }}" 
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

    /* Theme-aware Inputs for both Dark and Light modes */
    .custom-input {
        background-color: var(--bg-main) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 10px !important;
        color: var(--text-main) !important;
        font-size: 14px;
        padding: 10px 14px;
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
        background-color: var(--bg-main) !important;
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