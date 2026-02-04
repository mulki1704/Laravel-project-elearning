<?php
namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\BalasanDiskusi;
use App\Models\Diskusi;
use App\Models\Kelas;
use App\Models\Modul;
use App\Models\Pendaftaran;
use App\Models\Pengguna;
use App\Models\Tugas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        $admin = Pengguna::create([
            'username' => 'admin',
            'email'    => 'admin@universitas.ac.id',
            'password' => Hash::make('password123'),
            'role_id'  => 'admin',
        ]);

        // Create Instructors
        $instructor1 = Pengguna::create([
            'username' => 'dosen_budi',
            'email'    => 'budi@universitas.ac.id',
            'password' => Hash::make('password123'),
            'role_id'  => 'instructor',
        ]);

        $instructor2 = Pengguna::create([
            'username' => 'dosen_siti',
            'email'    => 'siti@universitas.ac.id',
            'password' => Hash::make('password123'),
            'role_id'  => 'instructor',
        ]);

        // Create Students
        $student1 = Pengguna::create([
            'username' => 'student_andi',
            'email'    => 'andi@student.universitas.ac.id',
            'password' => Hash::make('password123'),
            'role_id'  => 'student',
        ]);

        $student2 = Pengguna::create([
            'username' => 'student_maya',
            'email'    => 'maya@student.universitas.ac.id',
            'password' => Hash::make('password123'),
            'role_id'  => 'student',
        ]);

        $student3 = Pengguna::create([
            'username' => 'student_rini',
            'email'    => 'rini@student.universitas.ac.id',
            'password' => Hash::make('password123'),
            'role_id'  => 'student',
        ]);

        // Create Courses
        $course1 = Kelas::create([
            'title'         => 'Pemrograman Web Lanjut',
            'description'   => 'Mata kuliah ini membahas tentang pengembangan aplikasi web modern menggunakan framework Laravel dan Vue.js',
            'instruktur_id' => $instructor1->id,
        ]);

        $course2 = Kelas::create([
            'title'         => 'Basis Data',
            'description'   => 'Mata kuliah yang membahas konsep database relational, SQL, dan optimasi query',
            'instruktur_id' => $instructor1->id,
        ]);

        $course3 = Kelas::create([
            'title'         => 'Algoritma dan Pemrograman',
            'description'   => 'Mata kuliah dasar pemrograman dan algoritma untuk pemecahan masalah',
            'instruktur_id' => $instructor2->id,
        ]);

        // Create Modules for Course 1
        $module1 = Modul::create([
            'kelas_id' => $course1->id,
            'title'     => 'Pengenalan Laravel',
            'content'   => 'Pada modul ini kita akan mempelajari dasar-dasar framework Laravel termasuk routing, controller, dan view.',
            'order'     => 1,
        ]);

        $module2 = Modul::create([
            'kelas_id' => $course1->id,
            'title'     => 'Eloquent ORM',
            'content'   => 'Modul ini membahas tentang Eloquent ORM untuk interaksi dengan database.',
            'order'     => 2,
        ]);

        $module3 = Modul::create([
            'kelas_id' => $course1->id,
            'title'     => 'RESTful API',
            'content'   => 'Modul ini membahas pembuatan RESTful API menggunakan Laravel.',
            'order'     => 3,
        ]);

        // Create Modules for Course 2
        $module4 = Modul::create([
            'kelas_id' => $course2->id,
            'title'     => 'Pengenalan Database',
            'content'   => 'Konsep dasar database relational dan ERD.',
            'order'     => 1,
        ]);

        $module5 = Modul::create([
            'kelas_id' => $course2->id,
            'title'     => 'SQL Dasar',
            'content'   => 'Mempelajari query SQL dasar: SELECT, INSERT, UPDATE, DELETE.',
            'order'     => 2,
        ]);

        // Create Modules for Course 3
        $module6 = Modul::create([
            'kelas_id' => $course3->id,
            'title'     => 'Dasar Pemrograman',
            'content'   => 'Konsep variabel, tipe data, dan operator.',
            'order'     => 1,
        ]);

        // Create Assignments
        $assignment1 = Tugas::create([
            'modul_id'   => $module1->id,
            'title'       => 'Membuat Aplikasi CRUD Sederhana',
            'description' => 'Buatlah aplikasi CRUD sederhana menggunakan Laravel dengan fitur Create, Read, Update, dan Delete.',
            'due_date'    => now()->addDays(7),
        ]);

        $assignment2 = Tugas::create([
            'modul_id'   => $module2->id,
            'title'       => 'Implementasi Relasi Database',
            'description' => 'Implementasikan relasi One-to-Many dan Many-to-Many menggunakan Eloquent ORM.',
            'due_date'    => now()->addDays(10),
        ]);

        $assignment3 = Tugas::create([
            'modul_id'   => $module3->id,
            'title'       => 'Membuat RESTful API',
            'description' => 'Buatlah RESTful API lengkap dengan authentication menggunakan Laravel Sanctum.',
            'due_date'    => now()->addDays(14),
        ]);

        $assignment4 = Tugas::create([
            'modul_id'   => $module4->id,
            'title'       => 'Desain ERD',
            'description' => 'Buatlah Entity Relationship Diagram untuk sistem perpustakaan.',
            'due_date'    => now()->addDays(5),
        ]);

        $assignment5 = Tugas::create([
            'modul_id'   => $module5->id,
            'title'       => 'Query SQL',
            'description' => 'Selesaikan 10 soal query SQL yang diberikan.',
            'due_date'    => now()->addDays(7),
        ]);

        // Create Enrollments
        Pendaftaran::create([
            'pengguna_id'         => $student1->id,
            'kelas_id'       => $course1->id,
            'enrollment_date' => now()->subDays(30),
            'status'          => 'active',
        ]);

        Pendaftaran::create([
            'pengguna_id'         => $student1->id,
            'kelas_id'       => $course2->id,
            'enrollment_date' => now()->subDays(30),
            'status'          => 'active',
        ]);

        Pendaftaran::create([
            'pengguna_id'         => $student2->id,
            'kelas_id'       => $course1->id,
            'enrollment_date' => now()->subDays(25),
            'status'          => 'active',
        ]);

        Pendaftaran::create([
            'pengguna_id'         => $student2->id,
            'kelas_id'       => $course3->id,
            'enrollment_date' => now()->subDays(25),
            'status'          => 'active',
        ]);

        Pendaftaran::create([
            'pengguna_id'         => $student3->id,
            'kelas_id'       => $course2->id,
            'enrollment_date' => now()->subDays(20),
            'status'          => 'active',
        ]);

        Pendaftaran::create([
            'pengguna_id'         => $student3->id,
            'kelas_id'       => $course3->id,
            'enrollment_date' => now()->subDays(20),
            'status'          => 'active',
        ]);

        // Create Discussions
        $discussion1 = Diskusi::create([
            'kelas_id' => $course1->id,
            'pengguna_id'   => $student1->id,
            'title'     => 'Pertanyaan tentang Routing',
            'content'   => 'Bagaimana cara membuat route dengan parameter di Laravel?',
        ]);

        $discussion2 = Diskusi::create([
            'kelas_id' => $course1->id,
            'pengguna_id'   => $student2->id,
            'title'     => 'Error saat Migration',
            'content'   => 'Saya mendapat error ketika menjalankan php artisan migrate. Bagaimana solusinya?',
        ]);

        $discussion3 = Diskusi::create([
            'kelas_id' => $course2->id,
            'pengguna_id'   => $student3->id,
            'title'     => 'Perbedaan INNER JOIN dan LEFT JOIN',
            'content'   => 'Bisa dijelaskan perbedaan antara INNER JOIN dan LEFT JOIN?',
        ]);

        // Create Discussion Replies
        BalasanDiskusi::create([
            'diskusi_id' => $discussion1->id,
            'pengguna_id'       => $instructor1->id,
            'content'       => 'Anda bisa menggunakan Route::get(\'/user/{id}\', [UserController::class, \'show\']); untuk membuat route dengan parameter.',
        ]);

        BalasanDiskusi::create([
            'diskusi_id' => $discussion1->id,
            'pengguna_id'       => $student2->id,
            'content'       => 'Terima kasih penjelasannya Pak!',
        ]);

        BalasanDiskusi::create([
            'diskusi_id' => $discussion2->id,
            'pengguna_id'       => $instructor1->id,
            'content'       => 'Coba jalankan php artisan migrate:fresh --seed untuk reset database terlebih dahulu.',
        ]);

        BalasanDiskusi::create([
            'diskusi_id' => $discussion3->id,
            'pengguna_id'       => $instructor1->id,
            'content'       => 'INNER JOIN hanya menampilkan data yang cocok di kedua tabel, sedangkan LEFT JOIN menampilkan semua data dari tabel kiri meskipun tidak ada pasangan di tabel kanan.',
        ]);

        echo "\n✅ Database seeding completed successfully!\n";
        echo "-------------------------------------------\n";
        echo "Admin:\n";
        echo "  Username: admin\n";
        echo "  Password: password123\n\n";
        echo "Instructors:\n";
        echo "  Username: dosen_budi / Password: password123\n";
        echo "  Username: dosen_siti / Password: password123\n\n";
        echo "Students:\n";
        echo "  Username: student_andi / Password: password123\n";
        echo "  Username: student_maya / Password: password123\n";
        echo "  Username: student_rini / Password: password123\n";
        echo "-------------------------------------------\n";
    }
}

