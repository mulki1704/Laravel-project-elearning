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
        Schema::create('academic_calendar', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year'); // e.g., "2025/2026"
            $table->date('start_date');
            $table->date('end_date');
            $table->string('event_name');
            $table->text('description')->nullable();
            $table->enum('category', ['semester', 'exam', 'holiday', 'registration', 'other'])->default('other');
            $table->string('color', 7)->default('#3b82f6');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('pengguna')->onDelete('set null');
            $table->index(['start_date', 'end_date']);
            $table->index('academic_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_calendar');
    }
};
