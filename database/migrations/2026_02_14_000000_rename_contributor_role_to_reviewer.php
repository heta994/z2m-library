<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Rename the "contributor" role to "reviewer" across roles and role_requests.
     */
    public function up(): void
    {
        // Spatie: roles table
        DB::table('roles')->where('name', 'contributor')->update(['name' => 'reviewer']);

        // Pending/approved/rejected role requests
        DB::table('role_requests')->where('role', 'contributor')->update(['role' => 'reviewer']);
    }

    public function down(): void
    {
        DB::table('roles')->where('name', 'reviewer')->update(['name' => 'contributor']);
        DB::table('role_requests')->where('role', 'reviewer')->update(['role' => 'contributor']);
    }
};
