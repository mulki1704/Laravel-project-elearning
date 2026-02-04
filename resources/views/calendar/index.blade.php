@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Kalender Akademik
                    </h1>
                    <p class="text-gray-600 mt-1">Kelola jadwal dan event akademik Anda</p>
                </div>

                @if (auth()->user()->isInstructor() || auth()->user()->isAdmin())
                    <button onclick="openAddEventModal()"
                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg shadow-lg hover:shadow-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Event
                    </button>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div
                class="bg-green-50 border-l-4 border-green-500 text-green-800 px-6 py-4 rounded-lg mb-6 flex items-center shadow-sm">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Section -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6 border border-gray-100">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <h3 class="font-semibold text-gray-700">Filter & Pencarian</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📅 Bulan</label>
                    <select id="monthFilter"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $num => $name)
                            <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📆 Tahun</label>
                    <select id="yearFilter"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        @for ($y = date('Y') - 1; $y <= date('Y') + 2; $y++)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">🏷️ Tipe Event</label>
                    <select id="typeFilter"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Semua Tipe</option>
                        <option value="holiday">🏖️ Libur</option>
                        <option value="exam">📝 Ujian</option>
                        <option value="assignment">📚 Tugas</option>
                        <option value="meeting">👥 Pertemuan</option>
                        <option value="announcement">📢 Pengumuman</option>
                        <option value="other">📌 Lainnya</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Calendar Display -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6 border border-gray-100">
            <div id="calendar" class="calendar-container"></div>
        </div>

        <!-- Events List -->
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-center gap-2 mb-6">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h2 class="text-xl font-bold text-gray-800">Daftar Event</h2>
                <span class="ml-auto bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $events->count() }} Event
                </span>
            </div>
            <div class="space-y-3">
                @forelse($events as $event)
                    <div class="border-l-4 p-5 rounded-lg hover:shadow-md transition duration-300 bg-gray-50"
                        style="border-color: {{ $event->color }}">
                        <div class="flex justify-between items-start gap-4">
                            <div class="flex-1">
                                <div class="flex items-start gap-3">
                                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-2xl"
                                        style="background-color: {{ $event->color }}20">
                                        @switch($event->event_type)
                                            @case('holiday')
                                                🏖️
                                            @break

                                            @case('exam')
                                                📝
                                            @break

                                            @case('assignment')
                                                📚
                                            @break

                                            @case('meeting')
                                                👥
                                            @break

                                            @case('announcement')
                                                📢
                                            @break

                                            @default
                                                📌
                                        @endswitch
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-lg text-gray-800">{{ $event->title }}</h3>
                                        @if ($event->description)
                                            <p class="text-sm text-gray-600 mt-1">{{ $event->description }}</p>
                                        @endif
                                        <div class="flex flex-wrap items-center gap-3 mt-3">
                                            <span
                                                class="flex items-center gap-1 text-sm text-gray-700 bg-white px-3 py-1 rounded-full">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $event->event_date->format('d M Y') }}
                                            </span>
                                            @if ($event->time_range)
                                                <span
                                                    class="flex items-center gap-1 text-sm text-gray-700 bg-white px-3 py-1 rounded-full">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    {{ $event->time_range }}
                                                </span>
                                            @endif
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold"
                                                style="background-color: {{ $event->color }}; color: white;">
                                                {{ $event->type_name }}
                                            </span>
                                            @if ($event->course)
                                                <span
                                                    class="flex items-center gap-1 text-sm text-gray-700 bg-blue-50 px-3 py-1 rounded-full">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                    {{ $event->course->title }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (auth()->id() == $event->created_by || auth()->user()->isAdmin())
                                <div class="flex gap-2">
                                    <button onclick="editEvent({{ $event->id }})"
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('calendar.destroy', $event->id) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Hapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-gray-500 text-lg">Tidak ada event untuk bulan ini</p>
                            <p class="text-gray-400 text-sm mt-1">Tambahkan event pertama Anda!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Add/Edit Event Modal -->
        <div id="eventModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4 rounded-t-2xl">
                    <div class="flex items-center justify-between">
                        <h2 id="modalTitle" class="text-2xl font-bold flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Event
                        </h2>
                        <button onclick="closeEventModal()"
                            class="text-white hover:bg-white hover:bg-opacity-20 rounded-full p-1 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <form id="eventForm" method="POST" action="{{ route('calendar.store') }}" class="p-6">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="formMethod">

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                📝 Judul Event <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Masukkan judul event">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                📄 Deskripsi
                            </label>
                            <textarea name="description" rows="3"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Tambahkan deskripsi detail..."></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    📅 Tanggal <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="event_date" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    🏷️ Tipe Event <span class="text-red-500">*</span>
                                </label>
                                <select name="event_type" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <option value="holiday">🏖️ Libur</option>
                                    <option value="exam">📝 Ujian</option>
                                    <option value="assignment">📚 Tugas</option>
                                    <option value="meeting">👥 Pertemuan</option>
                                    <option value="announcement">📢 Pengumuman</option>
                                    <option value="other">📌 Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    🕐 Waktu Mulai
                                </label>
                                <input type="time" name="start_time"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    🕑 Waktu Selesai
                                </label>
                                <input type="time" name="end_time"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                🎨 Warna Event
                            </label>
                            <div class="flex gap-2 items-center">
                                <input type="color" name="color" value="#3b82f6"
                                    class="h-12 w-20 border border-gray-300 rounded-lg cursor-pointer">
                                <span class="text-sm text-gray-600">Pilih warna untuk identifikasi event di kalender</span>
                            </div>
                        </div>

                        @if ($courses->count() > 0)
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    📚 Kelas (Opsional)
                                </label>
                                <select name="kelas_id"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="is_public" checked
                                    class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                                <span class="ml-3 text-sm font-medium text-gray-700">
                                    🌐 Event Publik
                                    <span class="block text-xs text-gray-500 mt-1">Event akan terlihat oleh semua
                                        pengguna</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6 pt-6 border-t">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Event
                        </button>
                        <button type="button" onclick="closeEventModal()"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold transition duration-300">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/id.global.min.js"></script>

        <style>
            .calendar-container {
                min-height: 600px;
            }

            .fc {
                font-family: inherit;
            }

            .fc .fc-button-primary {
                background-color: #2563eb;
                border-color: #2563eb;
            }

            .fc .fc-button-primary:hover {
                background-color: #1d4ed8;
                border-color: #1d4ed8;
            }

            .fc .fc-button-primary:not(:disabled).fc-button-active {
                background-color: #1e40af;
                border-color: #1e40af;
            }

            .fc-daygrid-day-number {
                font-weight: 600;
            }

            .fc-event {
                cursor: pointer;
                border: none;
                padding: 2px 4px;
                font-size: 0.875rem;
            }

            .fc-event:hover {
                opacity: 0.9;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('calendar');
                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    initialDate: '{{ $year }}-{{ $month }}-01',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,listWeek'
                    },
                    buttonText: {
                        today: 'Hari Ini',
                        month: 'Bulan',
                        week: 'Minggu',
                        list: 'Daftar'
                    },
                    events: '{{ route('calendar.events.json') }}',
                    eventClick: function(info) {
                        if (info.event.extendedProps.editable) {
                            editEvent(info.event.id);
                        } else {
                            const description = info.event.extendedProps.description ||
                                'Tidak ada deskripsi';
                            const course = info.event.extendedProps.course || '-';
                            alert('📋 ' + info.event.title + '\n\n' + description + '\n\n📚 Kelas: ' +
                                course);
                        }
                    },
                    locale: 'id',
                    firstDay: 1,
                    height: 'auto',
                    eventDisplay: 'block',
                    displayEventTime: true,
                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    }
                });
                calendar.render();

                // Filter handlers
                document.getElementById('monthFilter').addEventListener('change', applyFilters);
                document.getElementById('yearFilter').addEventListener('change', applyFilters);
                document.getElementById('typeFilter').addEventListener('change', function() {
                    const month = document.getElementById('monthFilter').value;
                    const year = document.getElementById('yearFilter').value;
                    window.location.href =
                        `{{ route('calendar.index') }}?month=${month}&year=${year}&type=${this.value}`;
                });
            });

            function applyFilters() {
                const month = document.getElementById('monthFilter').value;
                const year = document.getElementById('yearFilter').value;
                window.location.href = `{{ route('calendar.index') }}?month=${month}&year=${year}`;
            }

            function openAddEventModal() {
                document.getElementById('modalTitle').innerHTML =
                    '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg> Tambah Event';
                document.getElementById('eventForm').action = '{{ route('calendar.store') }}';
                document.getElementById('formMethod').value = 'POST';
                document.getElementById('eventForm').reset();
                document.querySelector('[name="color"]').value = '#3b82f6';
                document.querySelector('[name="is_public"]').checked = true;
                document.getElementById('eventModal').classList.remove('hidden');
            }

            function closeEventModal() {
                document.getElementById('eventModal').classList.add('hidden');
            }

            function editEvent(id) {
                fetch(`/api/calendar/${id}`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            const event = data.data;
                            document.getElementById('modalTitle').innerHTML =
                                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg> Edit Event';
                            document.getElementById('eventForm').action = `/calendar/${id}`;
                            document.getElementById('formMethod').value = 'PUT';
                            document.querySelector('[name="title"]').value = event.title;
                            document.querySelector('[name="description"]').value = event.description || '';
                            document.querySelector('[name="event_date"]').value = event.event_date;
                            document.querySelector('[name="start_time"]').value = event.start_time || '';
                            document.querySelector('[name="end_time"]').value = event.end_time || '';
                            document.querySelector('[name="event_type"]').value = event.event_type;
                            document.querySelector('[name="color"]').value = event.color;
                            if (document.querySelector('[name="kelas_id"]')) {
                                document.querySelector('[name="kelas_id"]').value = event.kelas_id || '';
                            }
                            document.querySelector('[name="is_public"]').checked = event.is_public;
                            document.getElementById('eventModal').classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal memuat data event');
                    });
            }

            // Close modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeEventModal();
                }
            });

            // Close modal when clicking outside
            document.getElementById('eventModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeEventModal();
                }
            });
        </script>
    @endsection
