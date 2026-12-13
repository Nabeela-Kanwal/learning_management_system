<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SwPermission;
use App\Models\SwRole;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index()
    {
        $permissions = SwPermission::where('role_module', 'like', 'user')->get(['id', 'name', 'module'])->groupBy('module');
        return view("admin.roles.index", get_defined_vars());
    }

  

    public function delete(Request $request)
    {
        SwRole::where("id", $request->id)->where('module', 'like', 'user')->delete();
        return response()->json('done');
    }

    public function getRolePermissions($roleId)
    {
        $role = SwRole::where('module', 'like', 'user')->with('permissions')->findOrFail($roleId);
        $assignedIds = $role->permissions->pluck('id')->toArray();
        $permissions = SwPermission::where('role_module', 'like', 'user')->get(['id', 'name', 'module'])->groupBy('module');
        $html = view('admin.roles.editRender', compact('role', 'permissions', 'assignedIds'))->render();
        return response()->json(['html' => $html]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'permissions' => 'required|array',
        ]);

        $check = SwRole::where('name', $request->name)
            ->where('module', 'user')
            ->first();

        if ($check) {
            return response()->json(['message' => 'Role already registered'], 400);
        }

        $role = new SwRole();
        $role->name = $request->name;
        $role->guard_name = 'web';
        $role->module = 'user';
        $role->agency_id = null;
        $role->save();

        $role->permissions()->sync($request->permissions);

        return response()->json(['message' => 'Role successfully registered!']);
    }

    public function edit(Request $request)
    {
        $rules = [
            'role_id' => 'required',
            'name' => 'required|max:255',
            'permissions' => 'required|array',
        ];
        $validated = $request->validate($rules);
        $check = SwRole::where("name", 'like', $request->name)->where('module', 'like', 'user')->where('id', '!=', $request->role_id)->first();
        if (!empty($check)) {
            return response()->json(['message' => "Role already registered"], 400);
        }
        $role = SwRole::where('module', 'like', 'user')->findOrFail($request->role_id);
        $role->name = $request->name;
        $role->save();
        $role->permissions()->sync($request->permissions ?? [], true);
        return response()->json(['message' => "Role successfully updated!"]);
    }
}
