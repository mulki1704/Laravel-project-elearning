<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Rename tables to Indonesian
        Schema::rename('users', 'pengguna');
        Schema::rename('courses', 'kelas');
        Schema::rename('enrollments', 'pendaftaran');
        Schema::rename('modules', 'modul');
        Schema::rename('assignments', 'tugas');
        Schema::rename('submissions', 'pengumpulan');
        Schema::rename('discussions', 'diskusi');
        Schema::rename('discussion_replies', 'balasan_diskusi');
        Schema::rename('schedules', 'jadwal');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the renaming
        Schema::rename('pengguna', 'users');
        Schema::rename('kelas', 'courses');
        Schema::rename('pendaftaran', 'enrollments');
        Schema::rename('modul', 'modules');
        Schema::rename('tugas', 'assignments');
        Schema::rename('pengumpulan', 'submissions');
        Schema::rename('diskusi', 'discussions');
        Schema::rename('balasan_diskusi', 'discussion_replies');
        Schema::rename('jadwal', 'schedules');
    }
};
