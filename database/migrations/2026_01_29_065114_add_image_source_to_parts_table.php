<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->string('image_source', 20)->nullable()->after('status')->comment('local, url');
        });

        // 1. If image_path is set, it's definitely a local image (new system)
        DB::table('parts')->whereNotNull('image_path')->where('image_path', '!=', '')->update(['image_source' => 'local']);

        // 2. If source_link starts with http/https, it's an external URL
        DB::table('parts')
            ->whereNull('image_source')
            ->where(function($query) {
                $query->where('source_link', 'like', 'http://%')
                      ->orWhere('source_link', 'like', 'https://%');
            })
            ->update(['image_source' => 'url']);

        // 3. If source_link contains 'storage/' or 'parts/', it's a local path
        DB::table('parts')
            ->whereNull('image_source')
            ->whereNotNull('source_link')
            ->where(function($query) {
                $query->where('source_link', 'like', '%storage/%')
                      ->orWhere('source_link', 'like', 'parts/%');
            })
            ->update(['image_source' => 'local']);
            
        // 4. Any other non-null source_link is likely an external URL (if valid) or just text
        // We'll leave them as null image_source or set to 'url' IF it looks like a URL? 
        // Safer to leave null and let application logic handle fallback, or set to 'url' if it's not empty?
        // Let's set distinct sources only where we are sure.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->dropColumn('image_source');
        });
    }
};
