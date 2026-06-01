<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $letters = range('A', 'Z');

        DB::table('parts')
            ->select('id')
            ->orderBy('id')
            ->chunkById(500, function ($parts) use ($letters) {
                foreach ($parts as $part) {
                    $suffix = $letters[($part->id - 1) % count($letters)];
                    $serialId = $part->id . $suffix;

                    DB::table('parts')
                        ->where('id', $part->id)
                        ->update(['serial_id' => $serialId]);
                }
            });
    }

    public function down(): void
    {
        DB::table('parts')->update(['serial_id' => null]);
    }
};
