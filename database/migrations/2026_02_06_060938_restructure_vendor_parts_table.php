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
        Schema::table('part_vendors', function (Blueprint $table) {
            // Add vendor_sku if not exists (Internal SKU for vendor)
            if (!Schema::hasColumn('part_vendors', 'vendor_sku')) {
                $table->string('vendor_sku')->nullable()->after('vendor_part_number');
            }
            
            // Drop columns that were decided to be NOT relevant for vendors anymore
            // Vendor shouldn't manage these on the listing itself (they belong to core Part)
            // However, we verify if they exist before dropping to avoid errors
            if (Schema::hasColumn('part_vendors', 'manufacturer')) {
                $table->dropColumn('manufacturer'); 
            }
            if (Schema::hasColumn('part_vendors', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('part_vendors', 'image')) {
                $table->dropColumn('image'); // Vendors don't upload images anymore
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('part_vendors', function (Blueprint $table) {
            // Restore strict behavior is hard, but we can re-add columns
            $table->string('manufacturer')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            
            if (Schema::hasColumn('part_vendors', 'vendor_sku')) {
                $table->dropColumn('vendor_sku');
            }
        });
    }
};
