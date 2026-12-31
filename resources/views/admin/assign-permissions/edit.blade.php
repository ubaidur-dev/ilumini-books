@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-1 mb-md-0">
                    Assign Permissions &mdash; <span class="text-primary">{{ $role->name }}</span>
                </h5>
                <small class="text-muted">Check the permissions this role should have access to.</small>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.assign-permissions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.assign-permissions.update', $role->id) }}" method="POST" id="assignForm">
    @csrf
    @method('PUT')

    @php $activePermIds = old('permissions', $rolePermissionIds); @endphp
    @include('admin.roles.partials.permissions_tabs')

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Role created {{ us_date($role->created_at) }}
            </small>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.assign-permissions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Save Permissions
                </button>
            </div>
        </div>
    </div>
</form>

@endsection
