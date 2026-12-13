<?php

namespace Database\Seeders;

use App\Models\SwPermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard' => ['view'],
            'setting' => ['view'],
            'category' => ['view', 'create', 'edit', 'delete'],
            'sub_category' => ['view', 'create', 'edit', 'delete'],
            'user' => ['view', 'create', 'edit', 'delete'],
            'banner' => ['view', 'create', 'edit', 'delete'],
            'blog' => ['view', 'create', 'edit', 'delete'],
            'course' => ['view', 'create', 'edit'],
            'role' => ['view', 'create', 'edit', 'delete'],
            'contact' => ['view', 'edit', 'reply', 'delete'],
            'info' => ['view', 'create', 'edit', 'delete'],
            'instructor' => ['view', 'create', 'edit', 'delete'],
            'testimonial' => ['view', 'create', 'edit', 'delete'],
        ];

        DB::transaction(function () use ($modules) {
            foreach ($modules as $module => $actions) {
                foreach ($actions as $action) {
                    SwPermission::firstOrCreate([
                        'name' => $module.'_'.$action,
                        'role_module' => 'user',
                        'guard_name' => 'web',
                    ], ['module' => $module]);
                }
            }
        });
    }
}
