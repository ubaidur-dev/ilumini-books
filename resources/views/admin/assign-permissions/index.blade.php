@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-1 mb-md-0">Assign Permissions</h5>
                <small class="text-muted">Select a role to manage its permissions.</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="rolesTable">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Role Name</th>
                        <th>Guard</th>
                        <th>Permissions Assigned</th>
                        <th class="text-center" style="width:160px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td class="text-center text-muted">{{ $role->id }}</td>
                            <td><span class="fw-semibold">{{ $role->name }}</span></td>
                            <td><span class="badge bg-secondary">{{ $role->guard_name }}</span></td>
                            <td>
                                <span class="badge bg-primary rounded-pill">
                                    {{ $role->permissions_count }} permission{{ $role->permissions_count != 1 ? 's' : '' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.assign-permissions.edit', $role->id) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-key me-1"></i> Assign Permissions
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('custom-script')
<script>
$(function () {
    $('#rolesTable').DataTable({
        pageLength: 25,
        responsive: true,
        order: [[0, 'asc']],
        columnDefs: [
            { orderable: false, targets: [4] },
            { className: 'dt-center', targets: [0, 2, 3, 4] }
        ],
        language: { search: '_INPUT_', searchPlaceholder: 'Search roles...' }
    });
});
</script>
@endpush
