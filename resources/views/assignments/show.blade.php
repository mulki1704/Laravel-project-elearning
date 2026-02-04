@extends('layouts.app')

@section('title', $assignment->title)
@section('page-title', $assignment->title)
@section('page-subtitle', $assignment->module->course->title . ' - ' . $assignment->module->title)

@section('content')
    <div class="space-y-6">
        <!-- Assignment Header Card -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center mb-3">
                        <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold mb-1">{{ $assignment->title }}</h2>
                            <p class="text-blue-100 text-sm">{{ $assignment->module->course->title }} •
                                {{ $assignment->module->title }}</p>
                        </div>
                    </div>
                </div>
                @php
                    $isLate = $assignment->due_date < now();
                @endphp
                <div class="bg-white bg-opacity-20 rounded-lg px-4 py-3 text-center">
                    <div class="text-xs text-blue-100 mb-1">Deadline</div>
                    <div class="text-lg font-bold">{{ $assignment->due_date->locale('id')->isoFormat('D MMM Y') }}</div>
                    <div class="text-sm">{{ $assignment->due_date->format('H:i') }} WIB</div>
                </div>
            </div>

            @if (Auth::user()->isStudent())
                @if ($userSubmission)
                    <!-- Tugas Sudah Dikumpulkan - Tampilkan Info Waktu Selesai -->
                    <div class="mt-4 bg-green-500 bg-opacity-20 rounded-lg p-4">
                        <div class="text-center text-white">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-lg font-bold">Tugas Telah Dikumpulkan</p>
                            </div>
                            <p class="text-sm font-medium">
                                {{ $userSubmission->submitted_at->locale('id')->isoFormat('dddd, D MMMM Y') }}
                            </p>
                            <p class="text-xs mt-1">
                                Pukul {{ $userSubmission->submitted_at->format('H:i') }} WIB
                            </p>
                            @if ($userSubmission->grade !== null)
                                <div class="mt-3 pt-3 border-t border-white border-opacity-30">
                                    <p class="text-sm mb-1">Nilai Anda:</p>
                                    <p class="text-4xl font-bold">{{ $userSubmission->grade }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @elseif (!$isLate)
                    <!-- Countdown Timer - Hanya Tampil Jika Belum Mengumpulkan -->
                    <div class="mt-4 bg-white bg-opacity-10 rounded-lg p-4">
                        <div class="text-center text-white">
                            <p class="text-sm font-medium mb-3">Waktu Tersisa:</p>
                            <div class="grid grid-cols-4 gap-3" id="countdown-timer">
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="days">-</div>
                                    <div class="text-xs uppercase">Hari</div>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="hours">-</div>
                                    <div class="text-xs uppercase">Jam</div>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="minutes">-</div>
                                    <div class="text-xs uppercase">Menit</div>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="seconds">-</div>
                                    <div class="text-xs uppercase">Detik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Deadline Berakhir -->
                    <div class="mt-4 bg-red-500 bg-opacity-20 rounded-lg p-3 text-center">
                        <p class="text-white font-bold">⏰ Deadline Telah Berakhir</p>
                    </div>
                @endif
            @else
                <!-- Untuk Dosen/Admin - Tetap Tampilkan Countdown atau Status -->
                @if (!$isLate)
                    <div class="mt-4 bg-white bg-opacity-10 rounded-lg p-4">
                        <div class="text-center text-white">
                            <p class="text-sm font-medium mb-3">Waktu Tersisa:</p>
                            <div class="grid grid-cols-4 gap-3" id="countdown-timer">
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="days">-</div>
                                    <div class="text-xs uppercase">Hari</div>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="hours">-</div>
                                    <div class="text-xs uppercase">Jam</div>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="minutes">-</div>
                                    <div class="text-xs uppercase">Menit</div>
                                </div>
                                <div class="bg-white bg-opacity-20 rounded-lg p-3">
                                    <div class="text-3xl font-bold" id="seconds">-</div>
                                    <div class="text-xs uppercase">Detik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-4 bg-red-500 bg-opacity-20 rounded-lg p-3 text-center">
                        <p class="text-white font-bold">⏰ Deadline Telah Berakhir</p>
                    </div>
                @endif
            @endif
        </div>

        <!-- Assignment Details -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Deskripsi Tugas
                </h3>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($assignment->description)) !!}
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-100">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-blue-600 mr-3" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <p class="text-xs text-blue-600 font-semibold">Batas Waktu</p>
                                <p class="text-sm font-bold text-gray-800">
                                    {{ $assignment->due_date->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                                <p class="text-xs text-gray-600">Pukul {{ $assignment->due_date->format('H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-purple-50 rounded-lg p-4 border border-purple-100">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-purple-600 mr-3" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <div>
                                <p class="text-xs text-purple-600 font-semibold">Total Submissions</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $assignment->submissions->count() }}</p>
                                <p class="text-xs text-gray-600">Mahasiswa mengumpulkan</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($isLate && !$userSubmission)
                    <div class="mt-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="font-bold text-red-800">Perhatian: Deadline sudah terlewat!</p>
                                <p class="text-sm text-red-700">Anda tidak dapat lagi mengumpulkan tugas ini.</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if (Auth::user()->isStudent())
            <!-- Student Submission Section -->
            @if ($userSubmission)
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-green-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Tugas Anda
                        </h3>
                    </div>

                    <div class="p-6">
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-5 mb-6">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold text-blue-900 text-lg">Status: Sudah Dikumpulkan</p>
                                        <p class="text-sm text-blue-700">
                                            {{ $userSubmission->submitted_at->locale('id')->isoFormat('dddd, D MMMM Y - HH:mm') }}
                                            WIB</p>
                                    </div>
                                </div>
                            </div>

                            @if ($userSubmission->grade !== null)
                                <div class="mt-4 bg-white border-2 border-green-300 rounded-xl p-5">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div
                                                class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-4">
                                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600 font-medium">Nilai Anda</p>
                                                <p class="text-4xl font-bold text-green-600">{{ $userSubmission->grade }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($userSubmission->feedback)
                                        <div class="mt-4 pt-4 border-t border-green-200">
                                            <p class="text-sm font-bold text-gray-800 mb-2 flex items-center">
                                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                                </svg>
                                                Feedback dari Dosen:
                                            </p>
                                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">
                                                {{ $userSubmission->feedback }}</p>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-center">
                                    <svg class="w-6 h-6 text-yellow-600 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-sm text-yellow-800 font-medium">Menunggu penilaian dari dosen</p>
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Jawaban Anda:
                            </h4>
                            <div class="bg-white rounded-lg p-4 border border-gray-300">
                                <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">
                                    {{ $userSubmission->content }}</p>
                            </div>

                            @if ($userSubmission->file_path)
                                <div class="mt-4">
                                    <a href="{{ Storage::url($userSubmission->file_path) }}" target="_blank"
                                        class="inline-flex items-center px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-md">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Download File Lampiran
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <!-- Submit Form -->
                <div id="submit" class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-green-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Kumpulkan Tugas
                        </h3>
                    </div>

                    <form action="{{ route('assignments.submit', $assignment->id) }}" method="POST"
                        enctype="multipart/form-data" class="p-6">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Jawaban (Opsional)
                            </label>
                            <textarea name="content" rows="10"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
                                placeholder="Tulis jawaban Anda di sini..."></textarea>
                            <p class="text-xs text-gray-500 mt-2">Anda bisa mengisi jawaban teks atau langsung upload file
                                lampiran</p>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                                File Lampiran (Opsional)
                            </label>
                            <div id="uploadArea"
                                class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition">
                                <input type="file" name="file" class="hidden" id="fileInput"
                                    accept=".pdf,.doc,.docx,.zip,.rar" onchange="handleFileSelect(event)">
                                <label for="fileInput" class="cursor-pointer" id="uploadLabel">
                                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <p class="text-sm font-medium text-gray-600">Klik untuk upload file</p>
                                    <p class="text-xs text-gray-500 mt-1">Max: 10MB. Format: PDF, DOC, DOCX, ZIP, RAR</p>
                                </label>

                                <!-- File Preview Area (Hidden by default) -->
                                <div id="filePreview" class="hidden mt-4">
                                    <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                <div id="fileIcon" class="text-4xl"></div>
                                                <div class="text-left">
                                                    <p id="fileName" class="text-sm font-semibold text-gray-800"></p>
                                                    <p id="fileSize" class="text-xs text-gray-500"></p>
                                                </div>
                                            </div>
                                            <button type="button" onclick="removeFile()"
                                                class="text-red-600 hover:text-red-800 transition">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex space-x-3 pt-4 border-t">
                            <button type="submit"
                                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-bold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-lg hover:shadow-xl"
                                {{ $isLate ? 'disabled' : '' }}>
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Kumpulkan Tugas
                            </button>
                            <a href="{{ route('assignments.index') }}"
                                class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            @endif
        @endif

        @if (Auth::user()->isInstructor() || Auth::user()->isAdmin())
            <!-- Instructor View: Submissions List -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-purple-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Daftar Submissions
                        </h3>
                        <div class="flex items-center space-x-4 text-sm">
                            <span class="px-3 py-1 bg-green-100 text-green-800 font-semibold rounded-full">
                                {{ $assignment->submissions->whereNotNull('grade')->count() }} Dinilai
                            </span>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 font-semibold rounded-full">
                                {{ $assignment->submissions->whereNull('grade')->count() }} Menunggu
                            </span>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b-2 border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    Mahasiswa</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    Tanggal Submit</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    Nilai</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($assignment->submissions as $submission)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                                <span
                                                    class="text-blue-600 font-bold text-sm">{{ $submission->user->getInitials() }}</span>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-800">{{ $submission->user->nama }}
                                                </p>
                                                <p class="text-xs text-gray-500">{{ $submission->user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-gray-800 font-medium">
                                            {{ $submission->submitted_at->locale('id')->isoFormat('D MMM Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ $submission->submitted_at->format('H:i') }}
                                            WIB</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($submission->grade !== null)
                                            <span
                                                class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Dinilai
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Perlu Dinilai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($submission->grade !== null)
                                            <span
                                                class="text-2xl font-bold text-green-600">{{ $submission->grade }}</span>
                                        @else
                                            <span class="text-gray-400 font-medium">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <button onclick="viewSubmission({{ $submission->id }})"
                                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition text-sm">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lihat & Nilai
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div
                                            class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada submission</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal for Grading -->
            <div id="gradingModal"
                class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                    <div
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 flex items-center justify-between sticky top-0 z-10">
                        <h3 class="text-xl font-bold text-white flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Detail Submission & Penilaian
                        </h3>
                        <button onclick="closeModal()" class="text-white hover:text-gray-200 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div id="modalContent" class="p-6">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if (!$isLate && (!Auth::user()->isStudent() || !$userSubmission))
        <script>
            // Countdown Timer - Hanya jalan jika belum mengumpulkan (untuk mahasiswa) atau untuk dosen/admin
            const deadline = new Date("{{ $assignment->due_date->format('Y-m-d H:i:s') }}").getTime();
            const countdownElement = document.getElementById('countdown-timer');

            if (countdownElement) {
                function updateCountdown() {
                    const now = new Date().getTime();
                    const distance = deadline - now;

                    if (distance < 0) {
                        countdownElement.innerHTML =
                            '<div class="col-span-4 text-center"><p class="text-2xl font-bold">⏰ Deadline Berakhir!</p></div>';
                        clearInterval(countdownInterval);
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    const daysEl = document.getElementById('days');
                    const hoursEl = document.getElementById('hours');
                    const minutesEl = document.getElementById('minutes');
                    const secondsEl = document.getElementById('seconds');

                    if (daysEl) daysEl.textContent = days.toString().padStart(2, '0');
                    if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
                    if (minutesEl) minutesEl.textContent = minutes.toString().padStart(2, '0');
                    if (secondsEl) secondsEl.textContent = seconds.toString().padStart(2, '0');

                    // Change color based on urgency
                    const timer = countdownElement;
                    if (days === 0 && hours < 1) {
                        // Less than 1 hour - red warning
                        timer.querySelectorAll('div > div:first-child').forEach(el => {
                            el.parentElement.classList.remove('bg-white');
                            el.parentElement.classList.add('bg-red-500');
                        });
                    } else if (days === 0 && hours < 24) {
                        // Less than 24 hours - yellow warning
                        timer.querySelectorAll('div > div:first-child').forEach(el => {
                            el.parentElement.classList.remove('bg-white');
                            el.parentElement.classList.add('bg-yellow-500');
                        });
                    }
                }

                // Update immediately
                updateCountdown();

                // Update every second
                const countdownInterval = setInterval(updateCountdown, 1000);
            }
        </script>
    @endif

    @if (Auth::user()->isInstructor() || Auth::user()->isAdmin())
        <script>
            // Modal functions for grading
            function viewSubmission(submissionId) {
                const modal = document.getElementById('gradingModal');
                const modalContent = document.getElementById('modalContent');

                console.log('Opening submission:', submissionId);

                // Show modal and loading state
                modal.classList.remove('hidden');
                modalContent.innerHTML =
                    '<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div><p class="mt-4 text-gray-600">Loading...</p></div>';

                const url = `/assignments/{{ $assignment->id }}/submissions/${submissionId}`;
                console.log('Fetching:', url);

                // Load submission data
                fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw new Error(err.error || `HTTP error! status: ${response.status}`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Data received:', data);

                        // Validate data - allow even if user is null, we'll show error in UI
                        if (!data || !data.id) {
                            throw new Error('Invalid submission data received from server');
                        }

                        // Handle missing user data gracefully
                        const userName = (data.user && data.user.nama) ? data.user.nama : 'Unknown User';
                        const userEmail = (data.user && data.user.email) ? data.user.email : 'N/A';
                        const userInitial = userName.charAt(0).toUpperCase();
                        const submittedDate = data.submitted_at ? new Date(data.submitted_at).toLocaleString('id-ID') :
                            'N/A';
                        const content = data.content || '';
                        const hasFile = data.file_path && data.file_path.trim() !== '';

                        // Show warning if user data is missing
                        const userWarning = !data.user ? `
                            <div class="mb-4 bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-yellow-700">
                                            <strong>Warning:</strong> Data mahasiswa tidak ditemukan. Mungkin mahasiswa sudah dihapus.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        ` : '';

                        modalContent.innerHTML = userWarning + `
                            <!-- Student Info -->
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 mb-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center mr-4">
                                            <span class="text-white font-bold text-lg">${userInitial}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800">${userName}</h4>
                                            <p class="text-sm text-gray-600">${userEmail}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Submitted at</p>
                                        <p class="font-semibold text-gray-800">${submittedDate}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Submission Content -->
                            <div class="mb-6">
                                <h5 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Jawaban
                                </h5>
                                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                    <p class="text-gray-700 whitespace-pre-wrap">${content || '<em class="text-gray-400">Tidak ada jawaban teks</em>'}</p>
                                </div>
                            </div>

                            <!-- File Attachment -->
                            ${hasFile ? `
                                        <div class="mb-6">
                                            <h5 class="font-bold text-gray-800 mb-3 flex items-center">
                                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                </svg>
                                                File Lampiran
                                            </h5>
                                            <a href="/storage/${data.file_path}" target="_blank" 
                                               class="inline-flex items-center px-4 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Download File
                                            </a>
                                        </div>
                                    ` : ''}

                            <!-- Grading Form -->
                            <form id="gradingForm" onsubmit="submitGrade(event, ${data.id})" class="border-t pt-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">
                                            Nilai (0-100) *
                                        </label>
                                        <input type="number" name="grade" min="0" max="100" step="0.01" required
                                               value="${data.grade !== null ? data.grade : ''}"
                                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition text-lg font-bold"
                                               placeholder="Masukkan nilai">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-2">
                                            Status Nilai
                                        </label>
                                        <div id="gradeStatus" class="h-full flex items-center">
                                            ${data.grade !== null && data.grade !== undefined ? 
                                                `<span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 font-bold rounded-lg">
                                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Sudah Dinilai
                                                        </span>` :
                                                `<span class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 font-bold rounded-lg">
                                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Belum Dinilai
                                                        </span>`
                                            }
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">
                                        Feedback untuk Mahasiswa (Opsional)
                                    </label>
                                    <textarea name="feedback" rows="4"
                                              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
                                              placeholder="Berikan feedback atau komentar...">${data.feedback || ''}</textarea>
                                </div>

                                ${data.feedback && data.feedback.trim() !== '' ? `
                                            <div class="mt-4 bg-blue-50 border-l-4 border-blue-600 p-4 rounded">
                                                <p class="text-sm font-semibold text-blue-800">Feedback Sebelumnya:</p>
                                                <p class="text-gray-700 mt-1">${data.feedback}</p>
                                            </div>
                                        ` : ''}

                                <div class="flex justify-end space-x-3 mt-6 pt-6 border-t">
                                    <button type="button" onclick="closeModal()"
                                            class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-bold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-lg">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Simpan Nilai
                                    </button>
                                </div>
                            </form>
                        `;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        modalContent.innerHTML = `
                            <div class="text-center py-8">
                                <svg class="w-16 h-16 text-red-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-red-600 font-semibold">Error loading submission data</p>
                                <p class="text-gray-500 text-sm mt-2">${error.message}</p>
                                <button onclick="closeModal()" class="mt-4 px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Close</button>
                            </div>
                        `;
                    });
            }

            function closeModal() {
                document.getElementById('gradingModal').classList.add('hidden');
            }

            function submitGrade(event, submissionId) {
                event.preventDefault();

                const formData = new FormData(event.target);

                fetch(`/assignments/{{ $assignment->id }}/submissions/${submissionId}/grade`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            grade: formData.get('grade'),
                            feedback: formData.get('feedback')
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            closeModal();
                            location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menyimpan nilai');
                    });
            }

            // Close modal on outside click
            document.getElementById('gradingModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        </script>
    @endif

    <script>
        // File upload handler
        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validate file size (10MB)
            const maxSize = 10 * 1024 * 1024; // 10MB in bytes
            if (file.size > maxSize) {
                alert('Ukuran file terlalu besar! Maksimal 10MB.');
                event.target.value = '';
                return;
            }

            // Show preview
            document.getElementById('uploadLabel').classList.add('hidden');
            document.getElementById('filePreview').classList.remove('hidden');

            // Set file name and size
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);

            // Set file icon based on type
            const fileIcon = document.getElementById('fileIcon');
            const extension = file.name.split('.').pop().toLowerCase();

            switch (extension) {
                case 'pdf':
                    fileIcon.textContent = '📄';
                    break;
                case 'doc':
                case 'docx':
                    fileIcon.textContent = '📝';
                    break;
                case 'zip':
                case 'rar':
                    fileIcon.textContent = '🗜️';
                    break;
                default:
                    fileIcon.textContent = '📎';
            }

            // Change border color to indicate success
            document.getElementById('uploadArea').classList.remove('border-gray-300');
            document.getElementById('uploadArea').classList.add('border-green-400');
        }

        function removeFile() {
            // Clear file input
            document.getElementById('fileInput').value = '';

            // Hide preview, show upload area
            document.getElementById('uploadLabel').classList.remove('hidden');
            document.getElementById('filePreview').classList.add('hidden');

            // Reset border color
            document.getElementById('uploadArea').classList.remove('border-green-400');
            document.getElementById('uploadArea').classList.add('border-gray-300');
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }
    </script>
@endsection
