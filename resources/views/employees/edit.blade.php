@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <!-- Optimized width for perfect laptop and mobile alignment -->
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">

            <!-- Card Container -->
            <div class="card border-0 shadow-lg pro-card" style="border-radius: 18px; overflow: hidden;">
                <div class="card-header text-center py-4 px-3 sub-header-card position-relative" style="border-bottom: 1px solid var(--border-color);">
                    <div class="position-absolute top-0 end-0 p-3">
                        <a href="{{ route('employees.index') }}" class="btn btn-reset-custom btn-sm rounded-pill px-3 py-1 shadow-sm d-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                    <div class="d-inline-flex align-items-center justify-content-center bg-purple bg-opacity-10 rounded-circle p-2 mb-2 text-purple">
                        @if($employee->photo)
                            <img src="{{ asset('storage/'.$employee->photo) }}" 
                                 class="rounded-circle shadow-lg" 
                                 width="70" height="70" style="object-fit: cover;">
                        @else
                            <div class="bg-purple text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 shadow-lg"
                                 style="width: 70px; height: 70px;">
                                {{ Str::substr($employee->name, 0, 2) }}
                            </div>
                        @endif
                    </div>
                    <h4 class="mb-0 fw-bold fs-4" style="color: var(--text-main);">Edit Employee</h4>
                    <p class="text-secondary small mt-1 mb-0">Update employee information</p>
                </div>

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

                    <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Department -->
                            <div class="col-12">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-building text-purple me-1"></i> Department <span class="text-danger">*</span>
                                </label>
                                <select name="department_id" class="form-select custom-input @error('department_id') is-invalid @enderror" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" 
                                            {{ $employee->department_id == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Name -->
                            <div class="col-12">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-person text-purple me-1"></i> Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" 
                                       class="form-control custom-input @error('name') is-invalid @enderror"
                                       value="{{ old('name', $employee->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email & Phone in 2 Columns on Laptop / 1 on Mobile -->
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-envelope text-purple me-1"></i> Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" 
                                       class="form-control custom-input @error('email') is-invalid @enderror"
                                       value="{{ old('email', $employee->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-phone text-purple me-1"></i> Phone
                                </label>
                                <input type="text" name="phone" 
                                       class="form-control custom-input"
                                       value="{{ old('phone', $employee->phone) }}" 
                                       placeholder="+91 98765 43210">
                            </div>

                            <!-- Update Photo Upload -->
                            <div class="col-12">
                                <label class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-camera text-purple me-1"></i> Update Profile Photo
                                </label>
                                <div class="border-2 border-dashed rounded-3 p-3 text-center upload-box">
                                    <input type="file" name="photo" class="form-control custom-file-input @error('photo') is-invalid @enderror"
                                           accept="image/*">
                                    <p class="text-secondary small mt-2 mb-0" style="font-size: 11px;">
                                        <i class="bi bi-cloud-upload me-1"></i> Drop image or click to upload (JPG/PNG, max 2MB)
                                    </p>
                                </div>
                                @error('photo')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-2">
                            <button type="submit" class="btn btn-purple-active px-4 shadow-sm flex-fill text-white py-2 d-flex align-items-center justify-content-center gap-2 text-decoration-none">
                                <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                                    <i class="bi bi-check2"></i>
                                </div>
                                <span>Update Employee</span>
                            </button>
                            <a href="{{ route('employees.index') }}" 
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

    .upload-box {
        border-color: var(--border-color) !important;
        background: var(--bg-sidebar) !important;
        border-radius: 12px !important;
    }

    .custom-file-input {
        background-color: var(--bg-card) !important;
        border: 1px dashed var(--border-color) !important;
        color: var(--text-muted) !important;
        font-size: 13px;
        border-radius: 8px;
    }

    .custom-file-input::-webkit-file-upload-button {
        background-color: var(--bg-card-hover);
        color: var(--text-main);
        border: 1px solid var(--border-color);
        padding: 6px 12px;
        border-radius: 6px;
        margin-right: 10px;
        transition: 0.2s;
    }

    .custom-file-input::-webkit-file-upload-button:hover {
        background-color: #db2777;
        color: white;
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

    .border-dashed {
        border-style: dashed !important;
    }
</style>
@endsection