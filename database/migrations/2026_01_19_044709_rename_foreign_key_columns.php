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
        // Rename foreign key columns in kelas table
        Schema::table('kelas', function (Blueprint $table) {
            $table->renameColumn('instructor_id', 'instruktur_id');
        });

        // Rename foreign key columns in pendaftaran table
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->renameColumn('user_id', 'pengguna_id');
            $table->renameColumn('course_id', 'kelas_id');
        });

        // Rename foreign key columns in modul table
        Schema::table('modul', function (Blueprint $table) {
            $table->renameColumn('course_id', 'kelas_id');
        });

        // Rename foreign key columns in tugas table
        Schema::table('tugas', function (Blueprint $table) {
            $table->renameColumn('module_id', 'modul_id');
        });

        // Rename foreign key columns in pengumpulan table
        Schema::table('pengumpulan', function (Blueprint $table) {
            $table->renameColumn('assignment_id', 'tugas_id');
            $table->renameColumn('user_id', 'pengguna_id');
        });

        // Rename foreign key columns in diskusi table
        Schema::table('diskusi', function (Blueprint $table) {
            $table->renameColumn('course_id', 'kelas_id');
            $table->renameColumn('user_id', 'pengguna_id');
        });

        // Rename foreign key columns in balasan_diskusi table
        Schema::table('balasan_diskusi', function (Blueprint $table) {
            $table->renameColumn('discussion_id', 'diskusi_id');
            $table->renameColumn('user_id', 'pengguna_id');
        });

        // Rename foreign key columns in jadwal table
        Schema::table('jadwal', function (Blueprint $table) {
            $table->renameColumn('course_id', 'kelas_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse kelas table
        Schema::table('kelas', function (Blueprint $table) {
            $table->renameColumn('instruktur_id', 'instructor_id');
        });

        // Reverse pendaftaran table
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->renameColumn('pengguna_id', 'user_id');
            $table->renameColumn('kelas_id', 'course_id');
        });

        // Reverse modul table
        Schema::table('modul', function (Blueprint $table) {
            $table->renameColumn('kelas_id', 'course_id');
        });

        // Reverse tugas table
        Schema::table('tugas', function (Blueprint $table) {
            $table->renameColumn('modul_id', 'module_id');
        });

        // Reverse pengumpulan table
        Schema::table('pengumpulan', function (Blueprint $table) {
            $table->renameColumn('tugas_id', 'assignment_id');
            $table->renameColumn('pengguna_id', 'user_id');
        });

        // Reverse diskusi table
        Schema::table('diskusi', function (Blueprint $table) {
            $table->renameColumn('kelas_id', 'course_id');
            $table->renameColumn('pengguna_id', 'user_id');
        });

        // Reverse balasan_diskusi table
        Schema::table('balasan_diskusi', function (Blueprint $table) {
            $table->renameColumn('diskusi_id', 'discussion_id');
            $table->renameColumn('pengguna_id', 'user_id');
        });

        // Reverse jadwal table
        Schema::table('jadwal', function (Blueprint $table) {
            $table->renameColumn('kelas_id', 'course_id');
        });
    }
};
