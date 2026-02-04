@extends('layouts.app')

@section('title', $course->title)
@section('page-title', $course->title)
@section('page-subtitle', 'Instructor: ' . $course->instructor->username)

@section('content')
    <div class="space-y-6">
        <!-- Course Header -->
        <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-xl shadow-lg overflow-hidden">
            <div class="p-8 text-white relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>

                <div class="relative z-10">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold mb-2">{{ $course->title }}</h1>
                            <p class="text-blue-100 leading-relaxed mb-4">{{ $course->description }}</p>

                            <div class="flex items-center space-x-2 mb-4">
                                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold">{{ $course->instructor->getInitials() }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium">Instructor</p>
                                    <p class="text-blue-100 text-sm">{{ $course->instructor->username }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mt-6">
                                <div class="bg-white bg-opacity-10 rounded-lg p-4 backdrop-blur-sm">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <div>
                                            <p class="text-2xl font-bold">{{ $course->modules->count() }}</p>
                                            <p class="text-xs text-blue-100">Modul</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white bg-opacity-10 rounded-lg p-4 backdrop-blur-sm">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <div>
                                            <p class="text-2xl font-bold">{{ $course->assignments->count() }}</p>
                                            <p class="text-xs text-blue-100">Tugas</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (Auth::user()->id == $course->instructor_id || Auth::user()->isAdmin())
                            <button onclick="document.getElementById('addModuleModal').classList.remove('hidden')"
                                class="ml-6 inline-flex items-center px-5 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition shadow-md">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Modul
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Modules -->
        <div class="space-y-5">
            @forelse($course->modules as $module)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center flex-1">
                                <div
                                    class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-lg mr-4 shadow-md">
                                    {{ $module->order }}
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-800">{{ $module->title }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($module->content, 100) }}</p>
                                    @if ($module->attachment_type)
                                        <div class="mt-2 flex items-center space-x-2">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                                {{ $module->attachment_type === 'pdf' ? 'bg-red-100 text-red-700' : 'bg-purple-100 text-purple-700' }}">
                                                @if ($module->attachment_type === 'pdf')
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    PDF
                                                @else
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z">
                                                        </path>
                                                    </svg>
                                                    Video
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('modules.show', $module->id) }}"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 transition shadow-md">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat Materi
                                </a>
                                <button onclick="toggleAssignments({{ $module->id }})"
                                    class="w-10 h-10 bg-white rounded-lg hover:bg-gray-100 transition flex items-center justify-center shadow-sm">
                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Assignments -->
                    <div id="assignments-{{ $module->id }}" class="hidden p-6 bg-gray-50">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-bold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Tugas dalam Modul ini
                            </h4>
                            @if (Auth::user()->id == $course->instructor_id || Auth::user()->isAdmin())
                                <button onclick="openAddAssignment({{ $module->id }})"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-md text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah Tugas
                                </button>
                            @endif
                        </div>

                        <div class="space-y-3">
                            @forelse($module->assignments as $assignment)
                                <div class="bg-white border-l-4 border-blue-500 rounded-lg p-4 hover:shadow-md transition">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-start">
                                                <div
                                                    class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                                    <svg class="w-5 h-5 text-blue-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h5 class="font-bold text-gray-800 mb-1">{{ $assignment->title }}</h5>
                                                    <div class="flex items-center text-sm text-gray-600">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        Deadline:
                                                        {{ $assignment->due_date->locale('id')->isoFormat('D MMM Y, HH:mm') }}
                                                        WIB
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="{{ route('assignments.show', $assignment->id) }}"
                                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-md">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            Lihat Tugas
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 bg-white rounded-lg border-2 border-dashed border-gray-300">
                                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="text-sm text-gray-500">Belum ada tugas dalam modul ini</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-md text-center py-16">
                    <div
                        class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada modul</h3>
                    <p class="text-gray-500 mb-4">Tambahkan modul pertama untuk memulai pembelajaran</p>
                </div>
            @endforelse
        </div>

        <!-- Forum Diskusi -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-green-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                        Forum Diskusi Kelas
                    </h3>
                    <button onclick="document.getElementById('createDiscussionModal').classList.remove('hidden')"
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Buat Diskusi Baru
                    </button>
                </div>
            </div>

            <div class="p-6 space-y-4">
                @forelse($course->discussions()->latest()->take(5)->get() as $discussion)
                    <div
                        class="border-l-4 border-green-500 bg-gradient-to-r from-green-50 to-emerald-50 p-5 rounded-r-lg hover:shadow-md transition">
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex-shrink-0 flex items-center justify-center shadow-md">
                                <span class="text-white font-bold">{{ $discussion->user->getInitials() }}</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-2">{{ $discussion->title }}</h4>
                                <p class="text-sm text-gray-700 leading-relaxed mb-3">
                                    {{ Str::limit($discussion->content, 150) }}</p>
                                <div class="flex items-center space-x-4 text-xs text-gray-600">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        {{ $discussion->user->username }}
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $discussion->created_at->locale('id')->diffForHumans() }}
                                    </span>
                                    <span class="flex items-center font-semibold text-green-600">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        {{ $discussion->replies->count() }} balasan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Belum ada diskusi</p>
                        <p class="text-sm text-gray-400">Mulai diskusi pertama untuk berbagi ide</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Add Module Modal -->
    <div id="addModuleModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-t-2xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold">Tambah Modul Baru</h3>
                    </div>
                    <button onclick="document.getElementById('addModuleModal').classList.add('hidden')"
                        class="w-8 h-8 bg-white bg-opacity-20 rounded-lg hover:bg-opacity-30 transition">
                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <form action="{{ route('courses.modules.store', $course->id) }}" method="POST"
                enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Modul</label>
                        <input type="text" name="title" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Konten</label>
                        <textarea name="content" rows="4"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Urutan</label>
                        <input type="number" name="order" value="{{ $course->modules->count() + 1 }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    </div>

                    <!-- Attachment Type Selection -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Materi Tambahan (Opsional)</label>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-2">
                                <input type="radio" id="no_attachment" name="attachment_type" value="" checked
                                    class="w-4 h-4 text-blue-600">
                                <label for="no_attachment" class="text-sm font-medium text-gray-700">Tidak ada
                                    lampiran</label>
                            </div>
                            <div class="flex items-center space-x-2">
                                <input type="radio" id="pdf_attachment" name="attachment_type" value="pdf"
                                    class="w-4 h-4 text-blue-600" onchange="toggleAttachmentFields()">
                                <label for="pdf_attachment" class="text-sm font-medium text-gray-700 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Upload File PDF
                                </label>
                            </div>
                            <div class="flex items-center space-x-2">
                                <input type="radio" id="video_attachment" name="attachment_type" value="video"
                                    class="w-4 h-4 text-blue-600" onchange="toggleAttachmentFields()">
                                <label for="video_attachment" class="text-sm font-medium text-gray-700 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z">
                                        </path>
                                    </svg>
                                    Link Video (YouTube, dll)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- PDF Upload Field -->
                    <div id="pdf_field" class="hidden">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Upload File PDF</label>
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-blue-500 transition">
                            <input type="file" name="attachment_file" accept=".pdf" class="w-full">
                            <p class="text-xs text-gray-500 mt-2">Maximum 10MB, format PDF</p>
                        </div>
                    </div>

                    <!-- Video URL Field -->
                    <div id="video_field" class="hidden">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Link Video</label>
                        <input type="url" name="attachment_video" placeholder="https://youtube.com/watch?v=..."
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                        <p class="text-xs text-gray-500 mt-2">Masukkan link video dari YouTube atau platform lainnya</p>
                    </div>
                </div>
                <div class="flex space-x-3 mt-6 pt-4 border-t">
                    <button type="submit"
                        class="flex-1 px-5 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-md">
                        Simpan Modul
                    </button>
                    <button type="button" onclick="document.getElementById('addModuleModal').classList.add('hidden')"
                        class="flex-1 px-5 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Create Discussion Modal -->
    <div id="createDiscussionModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-t-2xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold">Buat Diskusi Baru</h3>
                    </div>
                    <button onclick="document.getElementById('createDiscussionModal').classList.add('hidden')"
                        class="w-8 h-8 bg-white bg-opacity-20 rounded-lg hover:bg-opacity-30 transition">
                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <form action="{{ route('courses.discussions.store', $course->id) }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Diskusi</label>
                        <input type="text" name="title" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-green-500 focus:ring focus:ring-green-200 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Isi Diskusi</label>
                        <textarea name="content" rows="4" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-green-500 focus:ring focus:ring-green-200 transition"></textarea>
                    </div>
                </div>
                <div class="flex space-x-3 mt-6 pt-4 border-t">
                    <button type="submit"
                        class="flex-1 px-5 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-bold rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-md">
                        Posting Diskusi
                    </button>
                    <button type="button"
                        onclick="document.getElementById('createDiscussionModal').classList.add('hidden')"
                        class="flex-1 px-5 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAssignments(moduleId) {
            const element = document.getElementById('assignments-' + moduleId);
            element.classList.toggle('hidden');
        }

        function toggleAttachmentFields() {
            const pdfField = document.getElementById('pdf_field');
            const videoField = document.getElementById('video_field');
            const pdfRadio = document.getElementById('pdf_attachment');
            const videoRadio = document.getElementById('video_attachment');

            // Hide both fields first
            pdfField.classList.add('hidden');
            videoField.classList.add('hidden');

            // Show the selected field
            if (pdfRadio.checked) {
                pdfField.classList.remove('hidden');
            } else if (videoRadio.checked) {
                videoField.classList.remove('hidden');
            }
        }
    </script>
@endsection
