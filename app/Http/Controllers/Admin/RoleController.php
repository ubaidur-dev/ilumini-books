<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    


    public function index()
    {
        $roles = Role::withCount('permissions')->latest()->get();
        return view('admin.roles.index', compact('roles'));
    }

    


    public function create()
    {
        return view('admin.roles.create');
    }

    


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'guard_name' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {

            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => $validated['guard_name'] ?? 'web'
            ]);

            if (!empty($validated['permissions'])) {
                $permissionNames = Permission::whereIn('id', $validated['permissions'])
                                            ->pluck('name')
                                            ->toArray();
                $role->givePermissionTo($permissionNames);
            }

            return redirect()->route('admin.roles.index')
                ->with('success', 'Role created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating role: ' . $e->getMessage());
        }
    }

    


    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    


    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'guard_name' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            $role->update([
                'name' => $validated['name'],
                'guard_name' => $validated['guard_name'] ?? 'web'
            ]);

            if (!empty($validated['permissions'])) {
                $permissionNames = Permission::whereIn('id', $validated['permissions'])
                                            ->pluck('name')
                                            ->toArray();
                
                $role->syncPermissions($permissionNames);
            } else {
                $role->permissions()->detach();
            }

            return redirect()->route('admin.roles.index')
                ->with('success', 'Role updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating role: ' . $e->getMessage());
        }
    }

    


    public function destroy($id)
    {
        $role = \App\Models\Role::findOrFail($id);

        try {
            if ($role->users()->count()) { 
                return redirect()->route('admin.roles.index')
                    ->with('error', 'Cannot delete role. There are users assigned to this role.');
            }

            $role->permissions()->detach();
            $role->delete();

            return redirect()->route('admin.roles.index')
                ->with('success', 'Role deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Error deleting role: ' . $e->getMessage());
        }
    }
}