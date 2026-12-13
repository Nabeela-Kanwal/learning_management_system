<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SwRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'admin')->with('adminRole')->latest()->paginate(15);

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create', $this->formData(new User));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        User::create($data + ['role' => 'admin', 'is_super_admin' => false, 'image' => 'default.png', 'address' => '']);

        return redirect()->route('admin.user.index')->with('success', 'Admin user created successfully.');
    }

    public function edit(int $id)
    {
        $user = $this->findAdmin($id);
        $this->authorizeTarget($user);

        return view('admin.user.edit', $this->formData($user));
    }

    public function update(Request $request, int $id)
    {
        $user = $this->findAdmin($id);
        $this->authorizeTarget($user);
        $data = $this->validated($request, $user);
        if ($user->is_super_admin) {
            // Owner access cannot be removed through the ordinary admin form.
            unset($data['sw_role_id']);
            $data['status'] = '1';
        }
        if ($user->id === auth('admin')->id()) {
            abort_if($data['status'] !== '1', 422, 'You cannot deactivate your own account.');
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.user.index')->with('success', 'Admin user updated successfully.');
    }

    public function destroy(Request $request)
    {
        $request->validate(['id' => ['required', 'integer']]);
        $user = $this->findAdmin((int) $request->id);
        $this->authorizeTarget($user);
        abort_if($user->is_super_admin || $user->id === auth('admin')->id(), 422, 'You cannot delete the owner or your own account.');
        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'Admin user deleted successfully.');
    }

    private function findAdmin(int $id): User
    {
        return User::where('role', 'admin')->findOrFail($id);
    }

    private function authorizeTarget(User $user): void
    {
        $actor = auth('admin')->user();
        abort_if(! $actor->is_super_admin && ($user->is_super_admin
            || ($user->adminRole && ! $actor->canAssignAdminRole($user->adminRole))), 403);
    }

    private function formData(User $user): array
    {
        $actor = auth('admin')->user();
        $roles = SwRole::where('module', 'user')->where('guard_name', 'web')->with('permissions')->orderBy('name')->get()
            ->filter(fn ($role) => $actor->canAssignAdminRole($role));

        return compact('user', 'roles');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
            'status' => ['required', Rule::in(['0', '1'])],
            'sw_role_id' => [$user?->is_super_admin ? 'nullable' : 'required', 'integer', Rule::exists('sw_roles', 'id')->where('module', 'user')->where('guard_name', 'web')],
        ]);
        if (! empty($data['sw_role_id'])) {
            abort_unless(auth('admin')->user()->canAssignAdminRole(SwRole::findOrFail($data['sw_role_id'])), 403);
        }

        [$data['first_name'], $data['last_name']] = array_pad(preg_split('/\s+/', trim($data['name']), 2), 2, '');
        $data['phone'] = $data['phone'] ?? '';

        return $data;
    }
}
