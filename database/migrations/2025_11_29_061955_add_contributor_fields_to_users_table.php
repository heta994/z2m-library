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
            // Personal Info
            $table->string('organization_name')->nullable()->after('name');
            $table->string('role_title')->nullable()->after('organization_name');
            
            // Contact Info
            $table->string('contact_email')->nullable()->after('email');
            $table->string('phone_number')->nullable()->after('contact_email');
            $table->string('city')->nullable()->after('phone_number');
            $table->string('country')->nullable()->after('city');
            
            // Professional Info
            $table->string('website')->nullable()->after('country');
            $table->string('linkedin_profile')->nullable()->after('website');
            $table->text('bio')->nullable()->after('linkedin_profile');
            $table->json('expertise_tags')->nullable()->after('bio');
            
            // Read-Only (system)
            $table->boolean('is_verified')->default(false)->after('expertise_tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'organization_name',
                'role_title',
                'contact_email',
                'phone_number',
                'city',
                'country',
                'website',
                'linkedin_profile',
                'bio',
                'expertise_tags',
                'is_verified',
            ]);
        });
    }
};
