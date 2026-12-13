<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sw_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('module')->default('user');
            $table->string('guard_name')->default('web');
            $table->timestamps();
            $table->unique(['name', 'module']);
        });
        Schema::create('sw_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('module');
            $table->string('role_module')->default('user');
            $table->string('guard_name')->default('web');
            $table->timestamps();
            $table->unique(['name', 'role_module', 'guard_name']);
        });
        Schema::create('sw_permission_role', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('sw_roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('sw_permissions')->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sw_permission_role');
        Schema::dropIfExists('sw_permissions');
        Schema::dropIfExists('sw_roles');
    }
};
