<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SwPermission;
use App\Models\SwRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        return view('admin.role.index');
    }

    public function create()
    {
        return view('admin.role.create', $this->formData(new SwRole));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        DB::transaction(function () use ($data) {
            $role = SwRole::create(['name' => $data['name'], 'module' => 'user', 'guard_name' => 'web']);
            $role->permissions()->sync($data['permissions'] ?? []);
        });

        return redirect()->route('admin.role.index')->with('success', 'Role successfully created.');
    }

    public function edit(int $id)
    {
        return view('admin.role.edit', $this->formData($this->findRole($id)));
    }

    public function show(int $id)
    {
        $this->findRole($id);

        return redirect()->route('admin.role.edit', $id);
    }

    public function update(Request $request, int $id)
    {
        $role = $this->findRole($id);
        $data = $this->validated($request, $role);
        DB::transaction(function () use ($role, $data) {
            $role->update(['name' => $data['name']]);
            $role->permissions()->sync($data['permissions'] ?? []);
        });

        return redirect()->route('admin.role.index')->with('success', 'Role successfully updated.');
    }

    public function destroy(int $id)
    {
        $role = $this->findRole($id);
        abort_if(\App\Models\User::where('sw_role_id', $id)->exists(), 422, 'This role is assigned to admin users. Reassign them before deleting it.');
        $role->delete();

        return redirect()->route('admin.role.index')->with('success', 'Role successfully deleted.');
    }

    private function findRole(int $id): SwRole
    {
        $role = SwRole::where('module', 'user')->where('guard_name', 'web')->findOrFail($id);
        abort_unless(auth('admin')->user()->canAssignAdminRole($role), 403);

        return $role;
    }

    private function formData(SwRole $role): array
    {
        return [
            'role' => $role,
            'permissions' => SwPermission::where('role_module', 'user')->where('guard_name', 'web')->orderBy('name')->get()->filter(fn ($permission) => auth('admin')->user()->hasAdminPermission($permission->name))->groupBy('module'),
            'assignedIds' => $role->exists ? $role->permissions()->pluck('sw_permissions.id')->all() : [],
        ];
    }

    private function validated(Request $request, ?SwRole $role = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('sw_roles', 'name')->where('module', 'user')->ignore($role?->id)],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'integer', 'distinct', Rule::exists('sw_permissions', 'id')->where('role_module', 'user')->where('guard_name', 'web')],
        ]);
        $permissions = SwPermission::whereIn('id', $data['permissions'] ?? [])->get();
        abort_unless($permissions->every(fn ($permission) => auth('admin')->user()->hasAdminPermission($permission->name)), 403);

        return $data;
    }
}
