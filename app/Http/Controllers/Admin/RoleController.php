<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->with('permissions')->get();
        $modules = Permission::modules();
        $actions = Permission::actions();
        $permissions = Permission::all()->groupBy('module');
        $allPermissions = Permission::all();

        return view('admin.roles.index', compact('roles', 'modules', 'actions', 'permissions', 'allPermissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
            'bypass_approval' => 'boolean',
        ]);

        $role = Role::create([
            'name'            => $validated['name'],
            'slug'            => Str::slug($validated['name']),
            'description'     => $validated['description'] ?? '',
            'bypass_approval' => $request->boolean('bypass_approval'),
            'is_teacher'      => $request->boolean('is_teacher'),
        ]);

        if (!empty($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        $role->load('permissions', 'users');
        $roles = Role::withCount('users')->get();
        $permissions = Permission::all()->groupBy('module');
        return view('admin.roles.edit', compact('role', 'roles', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
            'bypass_approval' => 'boolean',
        ]);

        $role->update([
            'name'            => $validated['name'],
            'slug'            => Str::slug($validated['name']),
            'description'     => $validated['description'] ?? '',
            'bypass_approval' => $request->boolean('bypass_approval'),
            'is_teacher'      => $request->boolean('is_teacher'),
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh user.');
        }

        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
