@extends('layouts.app')

@section('title', 'Tugas')
@section('page-title', 'Daftar Tugas')
@section('page-subtitle', 'Manage and track your assignments')

@section('content')
    <div class="space-y-6">
        <!-- Header dengan statistik -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Tugas</p>
                        <h3 class="text-3xl font-bold mt-1">{{ $assignments->total() }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium">Belum Dikerjakan</p>
                        <h3 class="text-3xl font-bold mt-1">
                            {{ $assignments->filter(function ($a) {return !$a->submissions->where('user_id', Auth::id())->first();})->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Sudah Dikumpulkan</p>
                        <h3 class="text-3xl font-bold mt-1">
                            {{ $assignments->filter(function ($a) {return $a->submissions->where('user_id', Auth::id())->first();})->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Sudah Dinilai</p>
                        <h3 class="text-3xl font-bold mt-1">
                            {{ $assignments->filter(function ($a) {$s = $a->submissions->where('user_id', Auth::id())->first();return $s && $s->grade !== null;})->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs dengan styling baru -->
        <div class="bg-white rounded-xl shadow-md p-2">
            <div class="flex flex-wrap gap-2">
                <a href="?status=all"
                    class="px-6 py-3 rounded-lg transition {{ request('status', 'all') == 'all' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    Semua Tugas
                </a>
                <a href="?status=pending"
                    class="px-6 py-3 rounded-lg transition {{ request('status') == 'pending' ? 'bg-yellow-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Belum Dikerjakan
                </a>
                <a href="?status=submitted"
                    class="px-6 py-3 rounded-lg transition {{ request('status') == 'submitted' ? 'bg-green-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Sudah Dikumpulkan
                </a>
                @if (Auth::user()->isInstructor() || Auth::user()->isAdmin())
                    <a href="?status=grading"
                        class="px-6 py-3 rounded-lg transition {{ request('status') == 'grading' ? 'bg-purple-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Perlu Dinilai
                    </a>
                @endif
            </div>
        </div>

        <!-- Assignments List dengan card design baru -->
        <div class="grid grid-cols-1 gap-5">
            @forelse($assignments as $assignment)
                @php
                    $isLate = $assignment->due_date < now();
                    $submission = $assignment->submissions->where('user_id', Auth::id())->first();
                    $daysLeft = now()->diffInDays($assignment->due_date, false);
                @endphp
                <div
                    class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-l-4 {{ $submission && $submission->grade !== null ? 'border-green-500' : ($submission ? 'border-blue-500' : ($isLate ? 'border-red-500' : 'border-yellow-500')) }}">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <!-- Header Tugas -->
                                <div class="flex items-start mb-3">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $submission && $submission->grade !== null ? 'from-green-400 to-green-600' : ($submission ? 'from-blue-400 to-blue-600' : ($isLate ? 'from-red-400 to-red-600' : 'from-yellow-400 to-yellow-600')) }} flex items-center justify-center mr-4 shadow-lg flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            @if ($submission && $submission->grade !== null)
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            @elseif($submission)
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            @elseif($isLate)
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            @endif
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $assignment->title }}</h3>
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if ($submission)
                                                @if ($submission->grade !== null)
                                                    <span
                                                        class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                                        </svg>
                                                        Nilai: {{ $submission->grade }}
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        Sudah Dikumpulkan
                                                    </span>
                                                @endif
                                            @elseif($isLate)
                                                <span
                                                    class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 text-xs font-bold rounded-full">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Terlambat
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Belum Dikumpulkan
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Deskripsi -->
                                <p class="text-gray-600 mb-4 leading-relaxed">{{ $assignment->description }}</p>

                                <!-- Info Cards -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                                    <div class="bg-blue-50 rounded-lg p-3 border border-blue-100">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            <div>
                                                <p class="text-xs text-blue-600 font-medium">Mata Kuliah</p>
                                                <p class="text-sm font-semibold text-gray-800">
                                                    {{ $assignment->module->course->title }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-purple-50 rounded-lg p-3 border border-purple-100">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-purple-600 mr-2" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                            <div>
                                                <p class="text-xs text-purple-600 font-medium">Modul</p>
                                                <p class="text-sm font-semibold text-gray-800">
                                                    {{ $assignment->module->title }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="bg-{{ $isLate ? 'red' : 'orange' }}-50 rounded-lg p-3 border border-{{ $isLate ? 'red' : 'orange' }}-100">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-{{ $isLate ? 'red' : 'orange' }}-600 mr-2"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <div>
                                                <p class="text-xs text-{{ $isLate ? 'red' : 'orange' }}-600 font-medium">
                                                    Deadline</p>
                                                <p class="text-sm font-semibold text-gray-800">
                                                    {{ $assignment->due_date->locale('id')->isoFormat('D MMM Y, HH:mm') }}
                                                </p>
                                                @if (!$isLate && $daysLeft >= 0)
                                                    <p class="text-xs text-gray-500">
                                                        {{ $daysLeft == 0 ? 'Hari ini!' : $daysLeft . ' hari lagi' }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if (Auth::user()->isInstructor() || Auth::user()->isAdmin())
                                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                        <div class="flex items-center justify-around text-center">
                                            <div>
                                                <p class="text-2xl font-bold text-gray-800">
                                                    {{ $assignment->submissions->count() }}</p>
                                                <p class="text-xs text-gray-600">Total Pengumpulan</p>
                                            </div>
                                            <div class="w-px h-10 bg-gray-300"></div>
                                            <div>
                                                <p class="text-2xl font-bold text-green-600">
                                                    {{ $assignment->submissions->whereNotNull('grade')->count() }}</p>
                                                <p class="text-xs text-gray-600">Sudah Dinilai</p>
                                            </div>
                                            <div class="w-px h-10 bg-gray-300"></div>
                                            <div>
                                                <p class="text-2xl font-bold text-yellow-600">
                                                    {{ $assignment->submissions->whereNull('grade')->count() }}</p>
                                                <p class="text-xs text-gray-600">Menunggu Penilaian</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col space-y-3 ml-6">
                                <a href="{{ route('assignments.show', $assignment->id) }}"
                                    class="inline-flex items-center justify-center px-5 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-lg hover:shadow-xl whitespace-nowrap">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat Detail
                                </a>
                                @if (!$submission && !$isLate && Auth::user()->isStudent())
                                    <button
                                        onclick="window.location='{{ route('assignments.show', $assignment->id) }}#submit'"
                                        class="inline-flex items-center justify-center px-5 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-lg hover:shadow-xl whitespace-nowrap">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        Kumpulkan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-md text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak ada tugas</h3>
                    <p class="text-gray-500">Belum ada tugas yang tersedia untuk saat ini</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($assignments->hasPages())
            <div class="flex justify-center">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>
@endsection
