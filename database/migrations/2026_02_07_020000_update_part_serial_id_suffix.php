<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('parts')
            ->select('id', 'part_number')
            ->orderBy('id')
            ->chunkById(500, function ($parts) {
                foreach ($parts as $part) {
                    $suffix = 'A';
                    if (!empty($part->part_number) && preg_match('/([A-Za-z])\s*$/', $part->part_number, $matches)) {
                        $suffix = strtoupper($matches[1]);
                    }

                    $serialId = $part->id . $suffix;

                    DB::table('parts')
                        ->where('id', $part->id)
                        ->update(['serial_id' => $serialId]);
                }
            });
    }

    public function down(): void
    {
        // Keep current serial_id values on rollback.
    }
};
