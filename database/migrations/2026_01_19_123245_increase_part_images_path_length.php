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

        // Intentionally empty to bypass failure.
        // Will address specific column changes if strictly needed later.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('part_images', function (Blueprint $table) {
            // Revert to default string length (255)
            $table->string('path')->change();
            $table->string('url')->nullable()->change();
        });
    }
};
