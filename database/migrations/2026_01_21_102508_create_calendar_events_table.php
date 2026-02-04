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
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('event_type', ['holiday', 'exam', 'assignment', 'meeting', 'announcement', 'other'])->default('other');
            $table->string('color', 7)->default('#3b82f6'); // Hex color for calendar display
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('kelas_id')->nullable(); // Optional: link to specific course
            $table->boolean('is_public')->default(true);        // Public events visible to all
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('pengguna')->onDelete('set null');
            $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');

            $table->index('event_date');
            $table->index('event_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};
