<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssignPermissionController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('permissions')->latest()->get();
        return view('admin.assign-permissions.index', compact('roles'));
    }

    public function edit(Role $role)
    {
        $groupedPermissions = Permission::orderBy('group')->orderBy('display_name')->orderBy('name')->get()
            ->groupBy(fn($p) => $p->group ?? 'other')
            ->map(fn($perms) => $perms->groupBy('module'));

        $rolePermissionIds = $role->permissions()
            ->whereNotNull('module')
            ->pluck('permissions.id')
            ->toArray();

        return view('admin.assign-permissions.edit', compact('role', 'groupedPermissions', 'rolePermissionIds'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $permissionNames = Permission::whereIn('id', $request->input('permissions', []))
            ->pluck('name')
            ->toArray();

        $role->syncPermissions($permissionNames);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('admin.assign-permissions.index')
            ->with('success', "Permissions for role \"{$role->name}\" updated successfully.");
    }
}
