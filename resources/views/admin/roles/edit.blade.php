@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">
                    Edit Role &mdash; <span class="text-primary">{{ $role->name }}</span>
                </h5>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Roles
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0"><i class="fas fa-shield-alt me-2 text-primary"></i>Role Details</h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role Name <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           name="name"
                           value="{{ old('name', $role->name) }}"
                           placeholder="e.g. manager, editor"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Lowercase letters and underscores only.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Guard Name</label>
                    <select class="form-select @error('guard_name') is-invalid @enderror" name="guard_name">
                        <option value="web" {{ old('guard_name', $role->guard_name) == 'web' ? 'selected' : '' }}>Web</option>
                        <option value="api" {{ old('guard_name', $role->guard_name) == 'api' ? 'selected' : '' }}>API</option>
                    </select>
                    @error('guard_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Created {{ us_date($role->created_at) }} &bull;
                Updated {{ us_date($role->updated_at) }}
            </small>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update Role
                </button>
            </div>
        </div>
    </div>
</form>

@endsection

@push('custom-script')
<script>
$(function () {
    $('input[name="name"]').on('blur', function () {
        $(this).val($(this).val().trim().toLowerCase().replace(/\s+/g, '_').replace(/[^a-z0-9_]/g, ''));
    });
});
</script>
@endpush
