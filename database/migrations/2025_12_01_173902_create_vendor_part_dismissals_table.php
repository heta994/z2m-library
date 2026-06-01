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
        Schema::create('vendor_part_dismissals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vendor_part_id');
            $table->string('dismissal_type'); // 'rejection_reason' or 're_rejection_reason'
            $table->timestamp('dismissed_at')->useCurrent();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('vendor_part_id')->references('id')->on('part_vendors')->onDelete('cascade');
            $table->unique(['user_id', 'vendor_part_id', 'dismissal_type'], 'vendor_part_dismissals_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_part_dismissals');
    }
};
