@extends('layouts.app')

@section('title', 'Kelola Enrollment')
@section('page-title', 'Kelola Enrollment')
@section('page-subtitle', 'Manajemen pendaftaran mahasiswa ke kelas')

@section('content')
    <div class="space-y-6">
        <!-- Add Enrollment Button -->
        <div class="flex justify-between items-center">
            <button onclick="document.getElementById('addEnrollmentModal').classList.remove('hidden')" class="btn-primary">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Enrollment
            </button>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Enrollments Table -->
        <div class="card">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Mahasiswa</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Dosen</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Terdaftar</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($enrollments as $enrollment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                            <span
                                                class="text-green-600 font-semibold text-sm">{{ $enrollment->user->getInitials() }}</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $enrollment->user->username }}</p>
                                            <p class="text-xs text-gray-500">{{ $enrollment->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">{{ $enrollment->course->title }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $enrollment->course->instructor->username }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($enrollment->status === 'active')
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Active</span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">Completed</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $enrollment->created_at->locale('id')->isoFormat('D MMMM YYYY') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        <form method="POST"
                                            action="{{ route('admin.enrollments.status', $enrollment->id) }}"
                                            class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm"
                                                title="Toggle Status">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                                </svg>
                                            </button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('admin.enrollments.destroy', $enrollment->id) }}"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus"
                                                onclick="return confirm('Yakin ingin menghapus enrollment ini?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Tidak ada enrollment
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $enrollments->links() }}
            </div>
        </div>
    </div>

    <!-- Add Enrollment Modal -->
    <div id="addEnrollmentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Tambah Enrollment</h3>
                <button onclick="document.getElementById('addEnrollmentModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.enrollments.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mahasiswa *</label>
                        <select name="user_id" required class="input-field">
                            <option value="">Pilih Mahasiswa</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}">{{ $student->username }} ({{ $student->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                        <select name="course_id" required class="input-field">
                            <option value="">Pilih Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit" class="btn-primary">
                            Simpan
                        </button>
                        <button type="button"
                            onclick="document.getElementById('addEnrollmentModal').classList.add('hidden')"
                            class="btn-secondary">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
