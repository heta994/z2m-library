<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('stickers')
            ->whereNotNull('avery_template')
            ->where('avery_template', '!=', '')
            ->update(['generator' => 'sticker2']);
    }

    public function down(): void
    {
        // no-op
    }
};
