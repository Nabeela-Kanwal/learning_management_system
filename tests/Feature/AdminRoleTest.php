<?php

namespace Tests\Feature;

use App\Models\SwPermission;
use App\Models\SwRole;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminRoleTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): void
    {
        $this->actingAs(new User(['id' => 1, 'name' => 'Admin', 'role' => 'admin', 'status' => '1', 'is_super_admin' => true]), 'admin');
    }

    public function test_guests_cannot_manage_roles(): void
    {
        $this->get(route('admin.role.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.role.store'), ['name' => 'Guest role'])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.role.destroy', 1))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_list_edit_clear_permissions_and_delete_role(): void
    {
        $this->admin();
        $name = 'Role '.uniqid();
        $permission = SwPermission::create(['name' => 'courses_view_'.uniqid(), 'module' => 'courses', 'role_module' => 'user', 'guard_name' => 'web']);
        $this->get(route('admin.role.index'))->assertOk()->assertSee('rolesTable');
        $this->get(route('admin.role.create'))->assertOk()->assertSee(str_replace('_', ' ', $permission->name));
        $this->post(route('admin.role.store'), ['name' => $name, 'permissions' => [$permission->id]])->assertRedirect(route('admin.role.index'));
        $role = SwRole::where('name', $name)->firstOrFail();
        $this->assertSame([$permission->id], $role->permissions->modelKeys());
        $this->getJson(route('admin.role.yajra', ['search' => ['value' => $name], 'columns' => [['data' => 'name', 'name' => 'name', 'searchable' => 'true']]]))->assertOk()->assertJsonPath('data.0.name', $name);
        $this->get(route('admin.role.edit', $role->id))->assertOk()->assertSee($name);
        $this->put(route('admin.role.update', $role->id), ['name' => $name.' changed'])->assertRedirect(route('admin.role.index'));
        $this->assertCount(0, $role->fresh()->permissions);
        $this->delete(route('admin.role.destroy', $role->id))->assertRedirect(route('admin.role.index'));
        $this->assertDatabaseMissing('sw_roles', ['id' => $role->id]);
        $this->assertDatabaseMissing('sw_permission_role', ['role_id' => $role->id]);
    }

    public function test_duplicate_names_invalid_permissions_and_foreign_modules_are_rejected(): void
    {
        $this->admin();
        $role = SwRole::create(['name' => 'Role '.uniqid(), 'module' => 'user', 'guard_name' => 'web']);
        $this->postJson(route('admin.role.store'), ['name' => $role->name])->assertUnprocessable()->assertJsonValidationErrors('name');
        $permission = SwPermission::create(['name' => 'private_'.uniqid(), 'module' => 'private', 'role_module' => 'other', 'guard_name' => 'web']);
        $this->putJson(route('admin.role.update', $role->id), ['name' => $role->name, 'permissions' => [$permission->id]])
            ->assertUnprocessable()->assertJsonValidationErrors('permissions.0');
        $this->putJson(route('admin.role.update', $role->id), ['name' => ['invalid']])->assertUnprocessable()->assertJsonValidationErrors('name');
        $foreignRole = SwRole::create(['name' => 'Other '.uniqid(), 'module' => 'other', 'guard_name' => 'web']);
        $this->get(route('admin.role.edit', $foreignRole->id))->assertNotFound();
        $this->delete(route('admin.role.destroy', $foreignRole->id))->assertNotFound();
        $this->get(route('admin.role.edit', 999999999))->assertNotFound();
    }
}
