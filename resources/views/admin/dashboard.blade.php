@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'Sistem Manajemen & Monitoring')

@section('content')
    <div class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">Total Users</p>
                        <h3 class="text-3xl font-bold mt-1">{{ $stats['total_users'] }}</h3>
                        <p class="text-xs text-blue-100 mt-2">
                            {{ $stats['total_students'] }} Mahasiswa, {{ $stats['total_instructors'] }} Dosen
                        </p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>

            <div class="card bg-gradient-to-br from-green-500 to-green-600 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">Total Courses</p>
                        <h3 class="text-3xl font-bold mt-1">{{ $stats['total_courses'] }}</h3>
                        <p class="text-xs text-green-100 mt-2">
                            {{ $stats['total_enrollments'] }} Enrollments Aktif
                        </p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>

            <div class="card bg-gradient-to-br from-purple-500 to-purple-600 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">Total Assignments</p>
                        <h3 class="text-3xl font-bold mt-1">{{ $stats['total_assignments'] }}</h3>
                        <p class="text-xs text-purple-100 mt-2">
                            {{ $stats['total_submissions'] }} Submissions
                        </p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>

            <div class="card bg-gradient-to-br from-orange-500 to-orange-600 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">Pending Grading</p>
                        <h3 class="text-3xl font-bold mt-1">{{ $stats['pending_submissions'] }}</h3>
                        <p class="text-xs text-orange-100 mt-2">
                            Perlu Penilaian
                        </p>
                    </div>
                    <svg class="w-16 h-16 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('users.create') }}"
                    class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition text-center">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Tambah User</span>
                </a>

                <a href="{{ route('admin.enrollments') }}"
                    class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition text-center">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Kelola Enrollment</span>
                </a>

                <a href="{{ route('admin.activity-log') }}"
                    class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition text-center">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Activity Log</span>
                </a>

                <a href="{{ route('admin.reports') }}"
                    class="p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition text-center">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Laporan</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Users -->
            <div class="card">
                <h3 class="text-lg font-bold text-gray-800 mb-4">User Terbaru</h3>
                <div class="space-y-3">
                    @foreach ($recentUsers as $user)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center mr-3">
                                    <span
                                        class="text-primary-600 font-semibold text-sm">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $user->username }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full
                        {{ $user->role_id === 'admin' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $user->role_id === 'instructor' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $user->role_id === 'student' ? 'bg-green-100 text-green-800' : '' }}">
                                {{ ucfirst($user->role_id) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Courses -->
            <div class="card">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Kelas Terpopuler</h3>
                <div class="space-y-3">
                    @foreach ($courseStats as $course)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-medium text-gray-800">{{ $course->title }}</p>
                                <p class="text-xs text-gray-500">{{ $course->instructor->username }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-primary-600">{{ $course->students_count }} mahasiswa
                                </p>
                                <p class="text-xs text-gray-500">{{ $course->modules_count }} modul</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Submissions -->
        <div class="card">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Submissions Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">Mahasiswa</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">Tugas</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">Course</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">Waktu</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($recentSubmissions as $submission)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm">{{ $submission->user->username }}</td>
                                <td class="px-4 py-3 text-sm">{{ $submission->assignment->title }}</td>
                                <td class="px-4 py-3 text-sm">{{ $submission->assignment->module->course->title }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $submission->submitted_at->diffForHumans() }}</td>
                                <td class="px-4 py-3">
                                    @if ($submission->grade !== null)
                                        <span
                                            class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                            Dinilai ({{ $submission->grade }})
                                        </span>
                                    @else
                                        <span
                                            class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
