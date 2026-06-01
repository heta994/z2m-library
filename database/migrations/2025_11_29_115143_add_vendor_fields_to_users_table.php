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
        Schema::table('users', function (Blueprint $table) {
            // Vendor Business Information
            $table->string('brand_name')->nullable()->after('name');
            $table->string('company_name')->nullable()->after('brand_name');
            $table->string('contact_phone')->nullable()->after('phone_number');
            $table->json('vendor_metadata')->nullable()->after('expertise_tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'brand_name',
                'company_name',
                'contact_phone',
                'vendor_metadata',
            ]);
        });
    }
};
