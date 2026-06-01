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
        // 1. Create subcategories table if not exists
        if (!Schema::hasTable('subcategories')) {
            Schema::create('subcategories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained()->cascadeOnDelete();
                $table->string('name'); // short name
                $table->string('long_name')->nullable();
                $table->timestamps();
            });
        }

        // 2. Update parts table
        Schema::table('parts', function (Blueprint $table) {
            // Drop old columns if they exist
            if (Schema::hasColumn('parts', 'subcategory_name')) {
                $table->dropColumn('subcategory_name');
            }
            if (Schema::hasColumn('parts', 'subcategory_long_name')) {
                $table->dropColumn('subcategory_long_name');
            }

            // Add new foreign key if not exists
            if (!Schema::hasColumn('parts', 'subcategory_id')) {
                $table->foreignId('subcategory_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id']);
            $table->dropColumn('subcategory_id');
            
            // Re-add old columns (optional but good for rollback)
            $table->string('subcategory_name')->nullable();
            $table->string('subcategory_long_name')->nullable();
        });

        Schema::dropIfExists('subcategories');
    }
};
