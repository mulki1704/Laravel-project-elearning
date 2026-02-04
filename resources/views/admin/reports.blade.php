@extends('layouts.app')

@section('title', 'Laporan Sistem')
@section('page-title', 'Laporan Sistem')
@section('page-subtitle', 'Statistik dan analisis sistem')

@section('content')
    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card border-l-4 border-blue-500">
                <p class="text-sm text-gray-600 mb-1">Submission Rate</p>
                <p class="text-3xl font-bold text-gray-800">
                    {{ $stats['submission_rate']['total'] > 0 ? round(($stats['submission_rate']['submitted'] / $stats['submission_rate']['total']) * 100) : 0 }}%
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $stats['submission_rate']['submitted'] }} / {{ $stats['submission_rate']['total'] }} tugas
                </p>
            </div>

            <div class="card border-l-4 border-green-500">
                <p class="text-sm text-gray-600 mb-1">Graded Submissions</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['completion_rate']['graded'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Sudah dinilai</p>
            </div>

            <div class="card border-l-4 border-yellow-500">
                <p class="text-sm text-gray-600 mb-1">Pending Grading</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['completion_rate']['pending'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Menunggu penilaian</p>
            </div>

            <div class="card border-l-4 border-purple-500">
                <p class="text-sm text-gray-600 mb-1">Active Instructors</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['active_instructors'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Dosen aktif mengajar</p>
            </div>
        </div>

        <!-- Course Popularity -->
        <div class="card">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Top 5 Kelas Terpopuler</h3>
            <div class="space-y-4">
                @foreach ($stats['course_popularity'] as $index => $course)
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center mr-4">
                            <span class="text-primary-600 font-bold text-lg">#{{ $index + 1 }}</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800">{{ $course->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $course->instructor->username }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-primary-600">{{ $course->students_count }}</p>
                            <p class="text-xs text-gray-500">mahasiswa</p>
                        </div>
                        <div class="ml-4 w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-primary-600 h-2 rounded-full"
                                style="width: {{ $stats['course_popularity']->first()->students_count > 0 ? ($course->students_count / $stats['course_popularity']->first()->students_count) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Performance Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Completion Rate</h3>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Submissions Dinilai</span>
                            <span class="font-semibold">
                                {{ $stats['completion_rate']['graded'] + $stats['completion_rate']['pending'] > 0 ? round(($stats['completion_rate']['graded'] / ($stats['completion_rate']['graded'] + $stats['completion_rate']['pending'])) * 100) : 0 }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-green-500 h-3 rounded-full"
                                style="width: {{ $stats['completion_rate']['graded'] + $stats['completion_rate']['pending'] > 0 ? round(($stats['completion_rate']['graded'] / ($stats['completion_rate']['graded'] + $stats['completion_rate']['pending'])) * 100) : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">Pending Grading</span>
                            <span class="font-semibold">
                                {{ $stats['completion_rate']['graded'] + $stats['completion_rate']['pending'] > 0 ? round(($stats['completion_rate']['pending'] / ($stats['completion_rate']['graded'] + $stats['completion_rate']['pending'])) * 100) : 0 }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-yellow-500 h-3 rounded-full"
                                style="width: {{ $stats['completion_rate']['graded'] + $stats['completion_rate']['pending'] > 0 ? round(($stats['completion_rate']['pending'] / ($stats['completion_rate']['graded'] + $stats['completion_rate']['pending'])) * 100) : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="text-lg font-bold text-gray-800 mb-4">System Health</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800">System Status</span>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">Active</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800">Database</span>
                        </div>
                        <span
                            class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">Connected</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <span class="font-medium text-gray-800">Active Users</span>
                        </div>
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm font-semibold rounded-full">
                            {{ $stats['active_instructors'] }} Dosen
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
