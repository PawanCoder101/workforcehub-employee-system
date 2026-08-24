@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <!-- Optimized width for perfect laptop and mobile alignment -->
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">

            <!-- Main Card -->
            <div class="card border-0 shadow-lg pro-card" style="border-radius: 18px; overflow: hidden;">
                
                <!-- Header -->
                <div class="card-header text-center py-4 px-3 sub-header-card position-relative" style="border-bottom: 1px solid var(--border-color);">
                    <div class="position-absolute top-0 end-0 p-3">
                        <a href="{{ route('salaries.index') }}" 
                           class="btn btn-reset-custom btn-sm rounded-pill px-3 py-1 shadow-sm d-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                    <div class="d-inline-flex align-items-center justify-content-center bg-purple bg-opacity-10 rounded-circle p-3 mb-2 text-purple">
                        <i class="bi bi-cash-coin fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1 fs-4" style="color: var(--text-main);">Edit Salary</h4>
                    <p class="mb-0 text-secondary small mt-1">Update salary record for {{ $salary->employee->name }}</p>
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

                    <form action="{{ route('salaries.update', $salary->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Employee -->
                            <div class="col-12">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-person-badge text-purple me-1"></i> Employee <span class="text-danger">*</span>
                                </label>
                                <select name="employee_id" class="form-select custom-input @error('employee_id') is-invalid @enderror" required>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" 
                                            {{ $salary->employee_id == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->name }}
                                            @if($emp->department) — {{ $emp->department->name }} @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Month & Year in 2 Columns on Laptop / 1 on Mobile -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-calendar3 text-purple me-1"></i> Month <span class="text-danger">*</span>
                                </label>
                                <select name="month" class="form-select custom-input @error('month') is-invalid @enderror" required>
                                    @for($m=1; $m<=12; $m++)
                                        <option value="{{ $m }}"
                                            {{ $salary->month == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                                @error('month')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-calendar-check text-purple me-1"></i> Year <span class="text-danger">*</span>
                                </label>
                                <select name="year" class="form-select custom-input @error('year') is-invalid @enderror" required>
                                    @for($y=2023; $y<=2030; $y++)
                                        <option value="{{ $y }}"
                                            {{ $salary->year == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-currency-rupee text-purple me-1"></i> Amount <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="0.01" name="amount"
                                       class="form-control custom-input @error('amount') is-invalid @enderror"
                                       value="{{ old('amount', $salary->amount) }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-patch-check text-purple me-1"></i> Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select custom-input @error('status') is-invalid @enderror" required>
                                    <option value="Pending" {{ $salary->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Paid" {{ $salary->status == 'Paid' ? 'selected' : '' }}>Paid</option>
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
                                <span>Update Salary</span>
                            </button>
                            <a href="{{ route('salaries.index') }}" 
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