@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <!-- Optimized width for perfect laptop and mobile alignment -->
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">

            <!-- Card Container -->
            <div class="card border-0 shadow-lg pro-card" style="border-radius: 18px; overflow: hidden;">
                <div class="card-header text-center py-4 px-3 sub-header-card" style="border-bottom: 1px solid var(--border-color);">
                    <div class="d-inline-flex align-items-center justify-content-center bg-purple bg-opacity-10 rounded-circle p-3 mb-2 text-purple">
                        <i class="bi bi-person-plus-fill fs-3"></i>
                    </div>
                    <h4 class="mb-0 fw-bold fs-4" style="color: var(--text-main);">Add New Employee</h4>
                    <p class="text-secondary small mt-1 mb-0">Fill in the details to onboard a new team member</p>
                </div>

                <div class="card-body p-3 p-md-4 card-body-custom">

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-3 py-2 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the errors below.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <!-- Department -->
                            <div class="col-12">
                                <label for="department_id" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-building text-purple me-1"></i> Department <span class="text-danger">*</span>
                                </label>
                                <select name="department_id" id="department_id"
                                        class="form-select custom-input @error('department_id') is-invalid @enderror"
                                        required>
                                    <option value="">Choose Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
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
                                <label for="name" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-person text-purple me-1"></i> Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="name"
                                       class="form-control custom-input @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="John Doe" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email & Phone in 2 Columns on Laptop / 1 on Mobile -->
                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-envelope text-purple me-1"></i> Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" id="email"
                                       class="form-control custom-input @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="john@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="phone" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-phone text-purple me-1"></i> Phone Number
                                </label>
                                <input type="text" name="phone" id="phone"
                                       class="form-control custom-input @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="+91 98765 43210">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Photo Upload -->
                            <div class="col-12">
                                <label for="photo" class="form-label fw-semibold small mb-1" style="color: var(--text-main);">
                                    <i class="bi bi-camera text-purple me-1"></i> Profile Photo
                                </label>
                                <div class="border-2 border-dashed rounded-3 p-3 text-center upload-box">
                                    <input type="file" name="photo" id="photo" class="form-control custom-file-input @error('photo') is-invalid @enderror"
                                           accept="image/*" onchange="previewPhoto(event)">
                                    <div class="mt-2">
                                        <img id="photoPreview" src="{{ old('photo') ? asset('storage/'.old('photo')) : '' }}"
                                             class="rounded-circle shadow-sm" style="width: 70px; height: 70px; object-fit: cover; display: none;">
                                        <p class="text-secondary small mt-1 mb-0" style="font-size: 11px;">Click to upload • Max 2MB • JPG/PNG</p>
                                    </div>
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
                                <span>Save Employee</span>
                            </button>
                            <a href="{{ route('employees.index') }}"
                               class="btn btn-reset-custom px-4 flex-fill py-2 text-center d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-left me-1"></i> Back to List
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
    function previewPhoto(event) {
        const input = event.target;
        const preview = document.getElementById('photoPreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'inline-block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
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