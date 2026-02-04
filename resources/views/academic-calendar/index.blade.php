@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
    <div class="container-fluid px-4 py-6">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">📅 Kalender Akademik</h1>
                    <p class="text-gray-600">Kelola jadwal akademik universitas untuk tahun ajaran {{ $academicYear }}</p>
                </div>
                <button onclick="openAddModal()"
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Event
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <form method="GET" action="{{ route('academic-calendar.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Akademik</label>
                    <select name="academic_year"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        onchange="this.form.submit()">
                        @foreach ($academicYears as $year)
                            <option value="{{ $year }}" {{ $year == $academicYear ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <option value="semester" {{ $category == 'semester' ? 'selected' : '' }}>📚 Semester</option>
                        <option value="exam" {{ $category == 'exam' ? 'selected' : '' }}>📝 Ujian</option>
                        <option value="holiday" {{ $category == 'holiday' ? 'selected' : '' }}>🏖️ Libur</option>
                        <option value="registration" {{ $category == 'registration' ? 'selected' : '' }}>📋 Pendaftaran
                        </option>
                        <option value="other" {{ $category == 'other' ? 'selected' : '' }}>📌 Lainnya</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Calendar View -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div id="calendar"></div>
        </div>

        <!-- Events List -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">📋 Daftar Event</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Kategori</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Nama
                                Event</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Durasi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                                Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($events as $event)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4">
                                    <span class="text-2xl">{{ $event->category_emoji }}</span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full mr-3"
                                            style="background-color: {{ $event->color }}"></div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $event->event_name }}</div>
                                            @if ($event->description)
                                                <div class="text-sm text-gray-500">
                                                    {{ Str::limit($event->description, 50) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900">
                                    {{ $event->formatted_date_range }}
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900">
                                    {{ $event->duration_days }} hari
                                </td>
                                <td class="px-4 py-4">
                                    @if ($event->isOngoing())
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            🔴 Sedang Berlangsung
                                        </span>
                                    @elseif($event->hasEnded())
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Selesai
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            Akan Datang
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm space-x-2">
                                    <button onclick="editEvent({{ $event->id }})"
                                        class="text-blue-600 hover:text-blue-900 font-medium">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </button>
                                    <button onclick="deleteEvent({{ $event->id }})"
                                        class="text-red-600 hover:text-red-900 font-medium">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    Tidak ada event untuk tahun akademik {{ $academicYear }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="eventModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 id="modalTitle" class="text-2xl font-bold text-gray-900">Tambah Event Akademik</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                <form id="eventForm" class="space-y-4">
                    @csrf
                    <input type="hidden" id="eventId" name="event_id">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Akademik</label>
                        <input type="text" id="academic_year" name="academic_year" value="{{ $academicYear }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="2025/2026">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Event *</label>
                        <input type="text" id="event_name" name="event_name" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: Semester Ganjil 2025/2026">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai *</label>
                            <input type="date" id="start_date" name="start_date" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai *</label>
                            <input type="date" id="end_date" name="end_date" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                            <select id="category" name="category" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="semester">📚 Semester</option>
                                <option value="exam">📝 Ujian</option>
                                <option value="holiday">🏖️ Libur</option>
                                <option value="registration">📋 Pendaftaran</option>
                                <option value="other">📌 Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Warna</label>
                            <input type="color" id="color" name="color" value="#3b82f6"
                                class="w-full h-10 px-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea id="description" name="description" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Keterangan tambahan tentang event ini..."></textarea>
                    </div>

                    <div class="flex items-center gap-6 pt-4 border-t">
                        <button type="button" onclick="closeModal()"
                            class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition-all">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
        <style>
            .fc .fc-button-primary {
                background: linear-gradient(to right, #2563eb, #1d4ed8);
                border: none;
            }

            .fc .fc-button-primary:hover {
                background: linear-gradient(to right, #1d4ed8, #1e40af);
            }

            .fc .fc-button-primary:disabled {
                opacity: 0.6;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/id.global.min.js"></script>
        <script>
            let calendar;
            let currentEvent = null;

            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('calendar');

                calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'id',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,dayGridYear'
                    },
                    events: '{{ route('academic-calendar.events.json') }}?academic_year={{ $academicYear }}',
                    eventClick: function(info) {
                        viewEventDetails(info.event);
                    },
                    height: 'auto',
                    eventDisplay: 'block',
                    displayEventTime: false,
                });

                calendar.render();
            });

            function openAddModal() {
                document.getElementById('modalTitle').textContent = 'Tambah Event Akademik';
                document.getElementById('eventForm').reset();
                document.getElementById('eventId').value = '';
                document.getElementById('academic_year').value = '{{ $academicYear }}';
                document.getElementById('eventModal').classList.remove('hidden');
                currentEvent = null;
            }

            function closeModal() {
                document.getElementById('eventModal').classList.add('hidden');
                currentEvent = null;
            }

            function viewEventDetails(event) {
                const props = event.extendedProps;
                alert(
                    `${props.emoji} ${event.title}\n\nKategori: ${props.categoryName}\nTanggal: ${event.start.toLocaleDateString('id-ID')} - ${event.end ? new Date(event.end.getTime() - 86400000).toLocaleDateString('id-ID') : event.start.toLocaleDateString('id-ID')}\nDurasi: ${props.durationDays} hari\n\n${props.description || 'Tidak ada deskripsi'}`);
            }

            function editEvent(id) {
                fetch(`/academic-calendar/${id}`)
                    .then(response => response.json())
                    .then(data => {
                        // Implementation for editing would go here
                        alert('Edit functionality to be implemented');
                    });
            }

            function deleteEvent(id) {
                if (!confirm('Yakin ingin menghapus event ini?')) return;

                fetch(`{{ url('/academic-calendar') }}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        location.reload();
                    })
                    .catch(error => {
                        alert('Gagal menghapus event');
                        console.error(error);
                    });
            }

            document.getElementById('eventForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const eventId = document.getElementById('eventId').value;
                const url = eventId ? `/academic-calendar/${eventId}` : '{{ route('academic-calendar.store') }}';
                const method = eventId ? 'PUT' : 'POST';

                const data = {
                    academic_year: formData.get('academic_year'),
                    event_name: formData.get('event_name'),
                    start_date: formData.get('start_date'),
                    end_date: formData.get('end_date'),
                    category: formData.get('category'),
                    color: formData.get('color'),
                    description: formData.get('description'),
                };

                fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    })
                    .catch(error => {
                        alert('Gagal menyimpan event');
                        console.error(error);
                    });
            });
        </script>
    @endpush
@endsection
