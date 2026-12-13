<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('sw_role_id')->nullable()->constrained('sw_roles')->restrictOnDelete();
            $table->boolean('is_super_admin')->default(false);
        });
        // Preserve one existing administrator as the owner of access management.
        $owner = DB::table('users')->where('role', 'admin')->where('status', '1')->orderBy('id')->value('id');
        if ($owner) {
            DB::table('users')->where('id', $owner)->update(['is_super_admin' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sw_role_id');
            $table->dropColumn('is_super_admin');
        });
    }
};
