<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->foreignId('suggestion_id')->nullable()->after('created_by')->constrained('suggestions')->onDelete('set null');
            $table->foreignId('source_feedback_id')->nullable()->after('suggestion_id')->constrained('part_feedback')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->dropForeign(['suggestion_id']);
            $table->dropForeign(['source_feedback_id']);
        });
    }
};
