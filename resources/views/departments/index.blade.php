@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Title + Add Button -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-5 gap-3">
        <h2 class="fw-bold mb-0" style="color: var(--text-main);">
            <i class="bi bi-building text-purple me-3"></i>
            Departments
        </h2>

        <!-- Add New Button with Sidebar Icon Box Style -->
        <a href="{{ route('departments.create') }}" 
           class="btn btn-purple-active px-3 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-3 text-white text-decoration-none">
            <div class="btn-icon-box" style="width: 28px; height: 28px; font-size: 13px;">
                <i class="bi bi-plus-lg"></i>
            </div>
            <span class="pe-2">Add New</span>
        </a>
    </div>

    <!-- Departments Table Card -->
    <div class="card border-0 shadow-sm overflow-hidden pro-card" style="border-radius: 18px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table custom-table align-middle mb-0">
                    <thead class="sub-header-card">
                        <tr class="small text-uppercase tracking-wider">
                            <th class="ps-4 py-3 text-secondary">ID</th>
                            <th class="py-3 text-secondary">Department Name</th>
                            <th class="text-center py-3 text-secondary" width="200px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                        <tr>
                            <td class="ps-4 fw-medium text-secondary">{{ $dept->id }}</td>
                            <td class="fw-semibold table-text-main">{{ $dept->name }}</td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('departments.edit', $dept->id) }}" 
                                       class="action-icon-btn text-warning"
                                       data-bs-toggle="tooltip" title="Edit Department">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('departments.delete', $dept->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this department?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="action-icon-btn text-danger border-0 bg-transparent"
                                                data-bs-toggle="tooltip" title="Delete Department">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 mb-3 d-block text-secondary"></i>
                                <p class="mb-3 table-text-main">No departments found</p>
                                <a href="{{ route('departments.create') }}" class="btn btn-purple-active text-white px-4 py-2 d-inline-flex align-items-center gap-2 text-decoration-none">
                                    <i class="bi bi-plus-circle me-1"></i> Create First Department
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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

    /* Table text and background colors for both Dark and Light modes */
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