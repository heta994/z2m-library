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
            $table->timestamp('re_approved_at')->nullable()->after('approved_by');
            $table->unsignedBigInteger('re_approved_by')->nullable()->after('re_approved_at');
            $table->timestamp('re_rejected_at')->nullable()->after('notes');
            $table->unsignedBigInteger('re_rejected_by')->nullable()->after('re_rejected_at');
            $table->text('re_rejection_reason')->nullable()->after('re_rejected_by');
            
            $table->foreign('re_approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('re_rejected_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('part_vendors', function (Blueprint $table) {
            $table->dropForeign(['re_approved_by']);
            $table->dropForeign(['re_rejected_by']);
            $table->dropColumn(['re_approved_at', 're_approved_by', 're_rejected_at', 're_rejected_by', 're_rejection_reason']);
        });
    }
};
