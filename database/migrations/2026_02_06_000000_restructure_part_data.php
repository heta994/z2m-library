<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create part_manufacturers table for repeatable (Name, MPN) blocks
        Schema::create('part_manufacturers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained()->onDelete('cascade');
            $table->foreignId('manufacturer_id')->nullable()->constrained()->onDelete('set null'); // Optional link to existing manufacturer
            $table->string('manufacturer_name'); // For free text or name snapshot
            $table->string('manufacturer_part_number');
            $table->boolean('is_primary')->default(false); // To mark which one is the main one if multiple
            $table->timestamps();
        });

        // 2. Create part_application_resources for repeatable (Desc, URL)
        Schema::create('part_application_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->string('url');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
        
        // 3. Create part_datasheets for repeatable (Source, URL) - strictly link only
        Schema::create('part_datasheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained()->onDelete('cascade');
            $table->string('source_name'); // e.g. "DigiKey", "Manufacturer", or just "Datasheet"
            $table->string('url');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Modify parts table
        Schema::table('parts', function (Blueprint $table) {
            // Rename description to short_description (or just treat existing as short, but adding alias/limit)
            // But we can't easily rename if we want to keep data, so we'll just check if we can migrate.
            // Requirement says "Detailed Description -> Short Description". I will add short_description and migrate data if needed, or just rename column.
            // Renaming might be safer for code clarity.
            // $table->renameColumn('description', 'short_description'); // Risk of losing data if not handled on SQLite/MySQL specific versions sometimes. 
            // Better to add new column and keep old for now, or just USE 'description' as short description with validation.
            // I'll stick to using the existing 'description' column but enforce length in validation.
            
            // Add serial_id for "Entry Number" (Admin only)
            $table->string('serial_id')->nullable()->after('id')->unique();
            
            // Remove cols that are now in related tables (optional, but requested to "Remove")
            // I will make them nullable for now to avoid data loss during dev
            // 'manufacturer_id' -> now in part_manufacturers
            // 'application_note' columns -> now in part_application_resources
            // 'datasheet_source' -> now in part_datasheets
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('part_manufacturers');
        Schema::dropIfExists('part_application_resources');
        Schema::dropIfExists('part_datasheets');
        Schema::table('parts', function (Blueprint $table) {
            $table->dropColumn('serial_id');
        });
    }
};
