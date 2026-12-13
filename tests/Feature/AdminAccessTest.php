<?php

namespace Tests\Feature;

use App\Models\SwPermission;
use App\Models\SwRole;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use DatabaseTransactions;

    private function role(array $permissions): SwRole
    {
        $this->seed(PermissionSeeder::class);
        $role = SwRole::create(['name' => 'Access '.uniqid(), 'module' => 'user', 'guard_name' => 'web']);
        $role->permissions()->sync(SwPermission::whereIn('name', $permissions)->where('role_module', 'user')->pluck('id'));

        return $role;
    }

    private function admin(?SwRole $role = null, bool $owner = false): User
    {
        return User::factory()->create(['role' => 'admin', 'status' => '1', 'sw_role_id' => $role?->id, 'is_super_admin' => $owner]);
    }

    public function test_dashboard_sidebar_and_routes_follow_assigned_permissions(): void
    {
        $admin = $this->admin($this->role(['role_view']));
        $this->actingAs($admin, 'admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Roles &amp; Permissions', false)
            ->assertDontSee(route('admin.user.index'), false)->assertDontSee(route('admin.category.index'), false);
        $this->get(route('admin.role.index'))->assertOk()->assertDontSee('Add Role');
        $this->getJson(route('admin.role.yajra'))->assertOk();
        $this->get(route('admin.user.index'))->assertForbidden();
        $this->get(route('admin.category.yajra'))->assertForbidden();
        $this->post(route('admin.role.store'), ['name' => 'Denied'])->assertForbidden();
        $this->get(route('admin.role.create'))->assertForbidden();
        $this->get(route('admin.profile.index'))->assertOk();
    }

    public function test_owner_can_complete_admin_crud_and_password_is_hashed(): void
    {
        $owner = $this->admin(owner: true);
        $role = $this->role(['role_view']);
        $this->actingAs($owner, 'admin');
        $email = uniqid().'@example.com';
        $data = ['name' => 'New Admin', 'email' => $email, 'status' => '1', 'sw_role_id' => $role->id,
            'password' => 'secret-password', 'password_confirmation' => 'secret-password', 'is_super_admin' => true];
        $this->get(route('admin.user.create'))->assertOk();
        $this->post(route('admin.user.store'), $data)->assertRedirect(route('admin.user.index'));
        $user = User::where('email', $email)->firstOrFail();
        $this->assertFalse($user->is_super_admin);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->assertSame($role->id, $user->sw_role_id);
        $this->get(route('admin.user.index'))->assertOk()->assertSee($email);
        $this->get(route('admin.user.edit', $user->id))->assertOk();
        $password = $user->password;
        $this->put(route('admin.user.update', $user->id), array_replace($data, ['name' => 'Updated Admin', 'password' => '', 'password_confirmation' => '', 'status' => '0']))
            ->assertRedirect(route('admin.user.index'));
        $this->assertSame($password, $user->fresh()->password);
        $this->assertSame('Updated Admin', $user->fresh()->name);
        $this->delete(route('admin.user.destroy'), ['id' => $user->id])->assertRedirect(route('admin.user.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_delegated_admin_cannot_escalate_roles_or_edit_owner(): void
    {
        $admin = $this->admin($this->role(['user_view', 'user_create', 'user_edit', 'user_delete', 'role_view', 'role_edit']));
        $owner = $this->admin(owner: true);
        $higherRole = $this->role(['category_delete']);
        $this->actingAs($admin, 'admin');
        $this->get(route('admin.user.edit', $owner->id))->assertForbidden();
        $this->delete(route('admin.user.destroy'), ['id' => $owner->id])->assertForbidden();
        $this->post(route('admin.user.store'), ['name' => 'Escalation', 'email' => uniqid().'@example.com', 'password' => 'secret-password', 'password_confirmation' => 'secret-password', 'status' => '1', 'sw_role_id' => $higherRole->id])->assertForbidden();
        $permission = SwPermission::where('name', 'category_delete')->firstOrFail();
        $this->put(route('admin.role.update', $admin->sw_role_id), ['name' => 'Escalated', 'permissions' => [$permission->id]])->assertForbidden();
        $this->assertFalse($admin->fresh()->hasAdminPermission('category_delete'));
    }

    public function test_assigned_roles_owner_and_self_are_protected(): void
    {
        $owner = $this->admin(owner: true);
        $role = $this->role(['role_view']);
        $this->admin($role);
        $this->actingAs($owner, 'admin');
        $this->delete(route('admin.role.destroy', $role->id))->assertUnprocessable();
        $this->delete(route('admin.user.destroy'), ['id' => $owner->id])->assertUnprocessable();
        $this->assertDatabaseHas('sw_roles', ['id' => $role->id]);
    }

    public function test_invalid_admin_data_and_non_admin_targets_are_rejected(): void
    {
        $this->actingAs($this->admin(owner: true), 'admin');
        $this->postJson(route('admin.user.store'), ['name' => '', 'email' => 'invalid', 'password' => 'short', 'status' => '3', 'sw_role_id' => 999999999])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'password', 'status', 'sw_role_id']);
        $student = User::factory()->create(['role' => 'user']);
        $this->get(route('admin.user.edit', $student->id))->assertNotFound();
        $this->delete(route('admin.user.destroy'), ['id' => $student->id])->assertNotFound();
    }

    public function test_instructor_permissions_cannot_modify_an_admin_account(): void
    {
        $this->actingAs($this->admin($this->role(['instructor_view', 'instructor_edit', 'instructor_delete'])), 'admin');
        $owner = $this->admin(owner: true);
        $this->get(route('admin.instructor.edit', $owner->id))->assertNotFound();
        $this->delete(route('admin.instructor.destroy'), ['id' => $owner->id])->assertNotFound();
    }

    public function test_unassigned_disabled_and_non_admin_accounts_have_no_module_access(): void
    {
        $unassigned = $this->admin();
        $this->actingAs($unassigned, 'admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('No modules have been assigned');
        $this->get(route('admin.role.index'))->assertForbidden();
        $unassigned->update(['status' => '0']);
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create(['role' => 'instructor', 'status' => '1']), 'admin');
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_every_module_route_has_permission_middleware(): void
    {
        foreach (app('router')->getRoutes() as $route) {
            if (! str_starts_with($route->getName() ?? '', 'admin.')) {
                continue;
            }
            if (in_array($route->getName(), ['admin.', 'admin.dashboard', 'admin.login', 'admin.logout'], true)
                || str_starts_with($route->getName(), 'admin.profile.')) {
                continue;
            }
            $this->assertNotEmpty(array_filter($route->gatherMiddleware(), fn ($middleware) => str_starts_with($middleware, 'admin_permission:')), $route->getName());
        }
    }
}
