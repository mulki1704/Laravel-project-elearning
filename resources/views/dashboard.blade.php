@extends('layouts.app')

@section('title', 'Dashboard - Universitas E-Learning')
@section('page-title', 'Selamat Datang, ' . Auth::user()->username)
@section('page-subtitle', 'Welcome back, bapak dan, silahzem. Dosen')

@section('content')
    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Kelas Card -->
            <div class="card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Kelas</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_courses'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tugas Perlu Dinilai -->
            <div class="card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Tugas Perlu Dinilai</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['pending_grading'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Mahasiswa -->
            <div class="card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Mahasiswa</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_students'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-cyan-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tugas Terkumpul -->
            <div class="card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Tugas Terkumpul</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_submissions'] ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Schedule -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                <h3 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Jadwal Hari Ini - {{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                </h3>
            </div>
            <div class="p-6">
                @if ($todaySchedules->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($todaySchedules as $schedule)
                            <div
                                class="border-2 border-blue-200 rounded-lg p-4 hover:shadow-lg transition bg-gradient-to-br from-blue-50 to-purple-50">
                                <div class="flex items-start justify-between mb-3">
                                    <div
                                        class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <span class="px-3 py-1 bg-blue-600 text-white text-xs font-bold rounded-full">
                                        {{ date('H:i', strtotime($schedule->start_time)) }} -
                                        {{ date('H:i', strtotime($schedule->end_time)) }}
                                    </span>
                                </div>
                                <h4 class="font-bold text-gray-800 mb-2">{{ $schedule->course->title }}</h4>
                                <p class="text-sm text-gray-600 mb-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $schedule->course->instructor->username }}
                                </p>
                                @if ($schedule->room)
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        {{ $schedule->room }}
                                    </p>
                                @endif
                                <a href="{{ route('courses.show', $schedule->course_id) }}"
                                    class="mt-3 inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                    Lihat Kelas
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Tidak ada jadwal hari ini</p>
                        <p class="text-sm text-gray-400">Nikmati waktu luang Anda!</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kalender Tugas -->
            <div class="lg:col-span-2 card">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Kalender Tugas</h3>
                    <div class="flex items-center space-x-2">
                        <button onclick="changeMonth(-1)" class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <span id="currentMonth"
                            class="text-sm font-semibold text-gray-700 min-w-[120px] text-center"></span>
                        <button onclick="changeMonth(1)" class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Calendar -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Senin</th>
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Selasa</th>
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Rabu</th>
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Kamis</th>
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Jumat</th>
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Sabtu</th>
                                <th class="text-xs font-semibold text-gray-600 py-2 text-center">Minggu</th>
                            </tr>
                        </thead>
                        <tbody id="calendarBody">
                            <!-- Calendar will be generated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                let currentDate = new Date();
                const assignments = @json($upcomingAssignments ?? []);

                const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                function changeMonth(delta) {
                    currentDate.setMonth(currentDate.getMonth() + delta);
                    renderCalendar();
                }

                function renderCalendar() {
                    const year = currentDate.getFullYear();
                    const month = currentDate.getMonth();
                    const today = new Date();

                    // Update month display
                    document.getElementById('currentMonth').textContent =
                        `${monthNames[month]} ${year}`;

                    // Get first day of month (0 = Sunday, 1 = Monday, etc.)
                    const firstDay = new Date(year, month, 1).getDay();
                    // Adjust to make Monday = 0
                    const firstDayAdjusted = firstDay === 0 ? 6 : firstDay - 1;

                    // Get last day of month
                    const lastDate = new Date(year, month + 1, 0).getDate();

                    // Get last day of previous month
                    const prevLastDate = new Date(year, month, 0).getDate();

                    let calendarHTML = '';
                    let dayCount = 1;
                    let nextMonthDay = 1;

                    // Generate 6 weeks (max possible)
                    for (let week = 0; week < 6; week++) {
                        calendarHTML += '<tr class="border-b">';

                        for (let day = 0; day < 7; day++) {
                            const cellIndex = week * 7 + day;

                            if (cellIndex < firstDayAdjusted) {
                                // Previous month days
                                const prevDay = prevLastDate - firstDayAdjusted + cellIndex + 1;
                                calendarHTML += `<td class="py-3 text-center text-gray-400 text-sm">${prevDay}</td>`;
                            } else if (dayCount <= lastDate) {
                                // Current month days
                                const isToday = dayCount === today.getDate() &&
                                    month === today.getMonth() &&
                                    year === today.getFullYear();

                                const dateStr =
                                `${year}-${String(month + 1).padStart(2, '0')}-${String(dayCount).padStart(2, '0')}`;
                                const dayAssignments = assignments.filter(a => {
                                    if (!a.due_date) return false;
                                    const dueDate = new Date(a.due_date);
                                    return dueDate.getDate() === dayCount &&
                                        dueDate.getMonth() === month &&
                                        dueDate.getFullYear() === year;
                                });

                                let cellClass = 'py-3 text-center text-sm';
                                let dayClass = isToday ?
                                    'inline-flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-full font-bold' :
                                    'font-semibold';

                                calendarHTML += `<td class="${cellClass}">
                                    <div class="${dayClass}">${dayCount}</div>`;

                                if (dayAssignments.length > 0) {
                                    calendarHTML += '<div class="mt-1 space-y-1">';
                                    dayAssignments.slice(0, 2).forEach((assignment, idx) => {
                                        const colors = ['bg-blue-100 text-blue-800', 'bg-green-100 text-green-800',
                                            'bg-purple-100 text-purple-800'
                                        ];
                                        calendarHTML +=
                                            `<div class="text-xs px-2 py-1 rounded ${colors[idx % 3]} truncate" title="${assignment.title}">${assignment.title}</div>`;
                                    });
                                    if (dayAssignments.length > 2) {
                                        calendarHTML +=
                                            `<div class="text-xs text-gray-500">+${dayAssignments.length - 2} lagi</div>`;
                                    }
                                    calendarHTML += '</div>';
                                }

                                calendarHTML += '</td>';
                                dayCount++;
                            } else {
                                // Next month days
                                calendarHTML += `<td class="py-3 text-center text-gray-400 text-sm">${nextMonthDay}</td>`;
                                nextMonthDay++;
                            }
                        }

                        calendarHTML += '</tr>';

                        // Stop if we've shown all days of current month and filled the row
                        if (dayCount > lastDate && day === 6) break;
                    }

                    document.getElementById('calendarBody').innerHTML = calendarHTML;
                }

                // Initialize calendar on page load
                renderCalendar();
            </script>
        </div>

        <!-- Tugas dari Dosen -->
        @if(auth()->user()->isStudent() && $upcomingAssignments->count() > 0)
        <div class="card">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Tugas dari Dosen
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($upcomingAssignments as $assignment)
                    <div class="border-2 border-orange-200 rounded-lg p-5 hover:shadow-lg transition bg-gradient-to-br from-orange-50 to-yellow-50">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 mb-2">
                                    {{ $assignment->module->course->title }}
                                </span>
                                <h4 class="font-bold text-gray-800 mb-1">{{ $assignment->title }}</h4>
                                <p class="text-xs text-gray-600 mb-2">Modul: {{ $assignment->module->title }}</p>
                            </div>
                        </div>
                        
                        @if($assignment->description)
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit($assignment->description, 80) }}</p>
                        @endif

                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center text-xs text-gray-600">
                                <svg class="w-4 h-4 mr-1 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="font-medium">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                                </span>
                            </div>
                        </div>

                        @php
                            $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($assignment->due_date), false);
                            $isOverdue = $daysLeft < 0;
                            $isUrgent = $daysLeft <= 3 && $daysLeft >= 0;
                        @endphp

                        <div class="flex items-center justify-between">
                            @if($isOverdue)
                                <span class="text-xs font-medium text-red-600 bg-red-100 px-2 py-1 rounded-full">
                                    Terlambat
                                </span>
                            @elseif($isUrgent)
                                <span class="text-xs font-medium text-orange-600 bg-orange-100 px-2 py-1 rounded-full">
                                    {{ abs($daysLeft) }} hari lagi
                                </span>
                            @else
                                <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">
                                    {{ abs($daysLeft) }} hari lagi
                                </span>
                            @endif

                            <a href="{{ route('assignments.show', $assignment->id) }}" 
                               class="text-xs font-medium text-blue-600 hover:text-blue-800 flex items-center">
                                Lihat Detail
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Pengumuman -->
            <div class="card">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Pengumuman</h3>
                    <button class="btn-primary text-xs">+ Tambah Kelas</button>
                </div>

                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-sm text-gray-800 mb-2">Selamat Datang di LMS Universitas!</h4>
                        <p class="text-xs text-gray-600">Ayo bersama-sama menciptakan pemb elajaran yang bermanfaat!
                            Pastikan Anda sudah mengunggah semua password.</p>
                    </div>

                    @forelse($announcements ?? [] as $announcement)
                        <div class="border-l-4 border-blue-500 bg-blue-50 p-4 rounded">
                            <div class="flex items-start space-x-3">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-full flex-shrink-0 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-sm text-gray-800">{{ $announcement->title }}</h4>
                                    <p class="text-xs text-gray-600 mt-1">{{ $announcement->content }}</p>
                                    <p class="text-xs text-gray-500 mt-2">{{ $announcement->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">
                            <p class="text-sm">Tidak ada pengumuman</p>
                        </div>
                    @endforelse

                    <button class="text-primary-600 text-sm hover:underline w-full text-center">
                        Lihat Semua →
                    </button>
                </div>
            </div>
        </div>

        <!-- Kelas Saya -->
        @if (!empty($courses))
            <div class="card">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Kelas Saya</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($courses as $course)
                        <div class="border border-gray-200 rounded-lg hover:shadow-lg transition-shadow">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-32 rounded-t-lg relative">
                                <div class="absolute bottom-4 left-4 text-white">
                                    <h4 class="font-bold text-lg">{{ $course->title }}</h4>
                                    <p class="text-sm opacity-90">{{ $course->modules_count ?? 0 }} Modul</p>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Aktif
                                    </span>
                                    <span class="text-xs text-gray-600">{{ $course->students_count ?? 0 }}
                                        Mahasiswa</span>
                                </div>
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $course->description }}</p>
                                <a href="{{ route('courses.show', $course->id) }}"
                                    class="btn-primary w-full text-center text-sm">
                                    Kelola Kelas
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
