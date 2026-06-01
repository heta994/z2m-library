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
        Schema::create('kits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'pending', 'published'])->default('draft');

            // Creator / approver
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            // First approval / rejection
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('published_at')->nullable();

            // Re-approval / re-rejection
            $table->timestamp('re_approved_at')->nullable();
            $table->unsignedBigInteger('re_approved_by')->nullable();
            $table->timestamp('re_rejected_at')->nullable();
            $table->unsignedBigInteger('re_rejected_by')->nullable();
            $table->text('re_rejection_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('re_approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('re_rejected_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kits');
    }
};
