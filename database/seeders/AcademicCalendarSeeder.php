<?php
namespace Database\Seeders;

use App\Models\AcademicCalendar;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AcademicCalendarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first admin user
        $admin     = Pengguna::where('role_id', 'admin')->first();
        $createdBy = $admin ? $admin->id : null;

        $currentYear  = Carbon::now()->year;
        $academicYear = "{$currentYear}/" . ($currentYear + 1);

        // Sample academic calendar events for 2025/2026
        $events = [
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Semester Ganjil 2025/2026',
                'start_date'    => '2025-09-01',
                'end_date'      => '2026-01-31',
                'category'      => 'semester',
                'color'         => '#3b82f6',
                'description'   => 'Periode semester ganjil tahun akademik 2025/2026',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Libur Natal & Tahun Baru',
                'start_date'    => '2025-12-24',
                'end_date'      => '2026-01-02',
                'category'      => 'holiday',
                'color'         => '#ef4444',
                'description'   => 'Libur Natal dan Tahun Baru',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'UTS Semester Ganjil',
                'start_date'    => '2025-10-27',
                'end_date'      => '2025-11-08',
                'category'      => 'exam',
                'color'         => '#f59e0b',
                'description'   => 'Ujian Tengah Semester Ganjil',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'UAS Semester Ganjil',
                'start_date'    => '2026-01-12',
                'end_date'      => '2026-01-24',
                'category'      => 'exam',
                'color'         => '#f59e0b',
                'description'   => 'Ujian Akhir Semester Ganjil',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Daftar Ulang Mahasiswa Baru',
                'start_date'    => '2025-08-03',
                'end_date'      => '2025-08-15',
                'category'      => 'registration',
                'color'         => '#8b5cf6',
                'description'   => 'Periode daftar ulang mahasiswa baru',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'KRS Semester Ganjil',
                'start_date'    => '2025-08-25',
                'end_date'      => '2025-09-05',
                'category'      => 'registration',
                'color'         => '#8b5cf6',
                'description'   => 'Pengisian KRS semester ganjil',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Semester Genap 2025/2026',
                'start_date'    => '2026-02-02',
                'end_date'      => '2026-07-31',
                'category'      => 'semester',
                'color'         => '#3b82f6',
                'description'   => 'Periode semester genap tahun akademik 2025/2026',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'UTS Semester Genap',
                'start_date'    => '2026-04-06',
                'end_date'      => '2026-04-18',
                'category'      => 'exam',
                'color'         => '#f59e0b',
                'description'   => 'Ujian Tengah Semester Genap',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'UAS Semester Genap',
                'start_date'    => '2026-06-22',
                'end_date'      => '2026-07-04',
                'category'      => 'exam',
                'color'         => '#f59e0b',
                'description'   => 'Ujian Akhir Semester Genap',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Libur Semester Genap',
                'start_date'    => '2026-07-06',
                'end_date'      => '2026-08-15',
                'category'      => 'holiday',
                'color'         => '#ef4444',
                'description'   => 'Libur akhir semester genap',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Wisuda Periode I',
                'start_date'    => '2026-03-15',
                'end_date'      => '2026-03-15',
                'category'      => 'other',
                'color'         => '#10b981',
                'description'   => 'Upacara wisuda periode pertama',
            ],
            [
                'academic_year' => '2025/2026',
                'event_name'    => 'Dies Natalis Universitas',
                'start_date'    => '2025-11-20',
                'end_date'      => '2025-11-20',
                'category'      => 'other',
                'color'         => '#10b981',
                'description'   => 'Peringatan hari jadi universitas',
            ],
        ];

        foreach ($events as $event) {
            $event['created_by'] = $createdBy;
            $event['is_active']  = true;
            AcademicCalendar::create($event);
        }

        $this->command->info('Academic calendar events created successfully!');
    }
}
