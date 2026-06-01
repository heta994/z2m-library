<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('part_images', function (Blueprint $table) {
            // Make path nullable to support external URLs (which don't have local file paths)
            $table->string('path')->nullable()->change();
            // Make disk nullable to support external URLs (which don't use disk storage)
            $table->string('disk')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('part_images', function (Blueprint $table) {
            // Revert path to required (not nullable)
            $table->string('path')->nullable(false)->change();
            // Revert disk to have default value
            $table->string('disk')->default('public')->change();
        });
    }
};
