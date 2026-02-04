<?php
namespace Database\Seeders;

use App\Models\CalendarEvent;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class CalendarEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin or first user
        $admin = Pengguna::where('role_id', 'admin')->first() ?? Pengguna::first();

        if (! $admin) {
            $this->command->warn('No users found. Please create users first.');
            return;
        }

        $events = [
            [
                'title'       => 'Libur Semester',
                'description' => 'Libur semester genap 2025/2026',
                'event_date'  => now()->addDays(5)->format('Y-m-d'),
                'event_type'  => 'holiday',
                'color'       => '#ef4444',
                'is_public'   => true,
            ],
            [
                'title'       => 'Ujian Tengah Semester',
                'description' => 'UTS untuk semua mata kuliah',
                'event_date'  => now()->addDays(10)->format('Y-m-d'),
                'start_time'  => '08:00',
                'end_time'    => '12:00',
                'event_type'  => 'exam',
                'color'       => '#f59e0b',
                'is_public'   => true,
            ],
            [
                'title'       => 'Deadline Tugas Besar',
                'description' => 'Pengumpulan tugas besar pemrograman web',
                'event_date'  => now()->addDays(7)->format('Y-m-d'),
                'start_time'  => '23:59',
                'event_type'  => 'assignment',
                'color'       => '#8b5cf6',
                'is_public'   => true,
            ],
            [
                'title'       => 'Rapat Dosen',
                'description' => 'Rapat koordinasi dosen fakultas',
                'event_date'  => now()->addDays(3)->format('Y-m-d'),
                'start_time'  => '13:00',
                'end_time'    => '15:00',
                'event_type'  => 'meeting',
                'color'       => '#06b6d4',
                'is_public'   => false,
            ],
            [
                'title'       => 'Pengumuman Kelulusan',
                'description' => 'Pengumuman hasil kelulusan semester',
                'event_date'  => now()->addDays(30)->format('Y-m-d'),
                'event_type'  => 'announcement',
                'color'       => '#10b981',
                'is_public'   => true,
            ],
            [
                'title'       => 'Workshop AI & Machine Learning',
                'description' => 'Workshop tentang penerapan AI dalam industri',
                'event_date'  => now()->addDays(15)->format('Y-m-d'),
                'start_time'  => '09:00',
                'end_time'    => '16:00',
                'event_type'  => 'other',
                'color'       => '#3b82f6',
                'is_public'   => true,
            ],
        ];

        foreach ($events as $event) {
            CalendarEvent::create(array_merge($event, [
                'created_by' => $admin->id,
            ]));
        }

        $this->command->info('Calendar events seeded successfully!');
    }
}
