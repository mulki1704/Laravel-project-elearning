<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $module->title }} - UNIVERSITAS E-LEARNING</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="bg-white text-blue-600 p-2 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">UNIVERSITAS</h1>
                        <p class="text-xs text-blue-100">E-LEARNING</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">{{ auth()->user()->username }}</span>
                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-semibold shadow-lg">
                        {{ auth()->user()->getInitials() }}
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <div class="mb-6 flex items-center text-sm text-gray-600">
            <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition">Dashboard</a>
            <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"></path>
            </svg>
            <a href="{{ route('courses.index') }}" class="hover:text-blue-600 transition">Kelola Kelas</a>
            <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"></path>
            </svg>
            <a href="{{ route('courses.show', $module->kelas_id) }}"
                class="hover:text-blue-600 transition">{{ $module->course->nama }}</a>
            <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $module->title }}</span>
        </div>

        <!-- Module Header -->
        <div
            class="bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-xl shadow-xl overflow-hidden mb-8">
            <div class="relative p-8 text-white">
                <!-- Decorative Circles -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>

                <div class="relative z-10">
                    <div class="flex items-center space-x-3 mb-4">
                        <div
                            class="bg-white bg-opacity-20 backdrop-blur-lg rounded-full px-6 py-2 text-sm font-semibold">
                            Modul {{ $module->order }}
                        </div>
                        @if ($module->attachment_type)
                            <div
                                class="bg-white bg-opacity-20 backdrop-blur-lg rounded-full px-6 py-2 text-sm font-semibold flex items-center space-x-2">
                                @if ($module->attachment_type === 'pdf')
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span>PDF</span>
                                @elseif($module->attachment_type === 'video')
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z">
                                        </path>
                                    </svg>
                                    <span>Video</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <h1 class="text-4xl font-bold mb-3">{{ $module->title }}</h1>
                    <p class="text-blue-100 text-lg">{{ $module->course->title }}</p>

                    <div class="mt-6 flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center text-white font-semibold shadow-lg">
                                {{ substr($module->course->instructor->nama ?? 'U', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs text-blue-200">Dosen Pengampu</p>
                                <p class="font-semibold">{{ $module->course->instructor->nama }}</p>
                            </div>
                        </div>

                        <div class="h-8 w-px bg-white bg-opacity-30"></div>

                        <div>
                            <p class="text-sm text-blue-100">Dibuat</p>
                            <p class="font-semibold">{{ $module->created_at->locale('id')->isoFormat('D MMMM YYYY') }}
                            </p>
                        </div>

                        @if ($module->updated_at != $module->created_at)
                            <div class="h-8 w-px bg-white bg-opacity-30"></div>

                            <div>
                                <p class="text-sm text-blue-100">Diperbarui</p>
                                <p class="font-semibold">
                                    {{ $module->updated_at->locale('id')->isoFormat('D MMMM YYYY') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Material Content -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Deskripsi Materi
                        </h2>
                    </div>
                    <div class="p-6">
                        @if ($module->content)
                            <div class="prose max-w-none text-gray-700 leading-relaxed">
                                {!! nl2br(e($module->content)) !!}
                            </div>
                        @else
                            <p class="text-gray-500 italic">Tidak ada deskripsi untuk modul ini.</p>
                        @endif
                    </div>
                </div>

                <!-- PDF Viewer -->
                @if ($module->attachment_type === 'pdf')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div
                            class="bg-gradient-to-r from-red-500 to-orange-600 px-6 py-4 flex justify-between items-center">
                            <h2 class="text-xl font-bold text-white flex items-center">
                                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Dokumen PDF
                            </h2>
                            <a href="{{ Storage::url($module->attachment_url) }}" download
                                class="bg-white text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-50 transition flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Download PDF</span>
                            </a>
                        </div>
                        <div class="p-6">
                            <div class="bg-gray-100 rounded-lg overflow-hidden" style="height: 800px;">
                                <iframe src="{{ Storage::url($module->attachment_url) }}"
                                    class="w-full h-full border-0" type="application/pdf"></iframe>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Video Player -->
                @if ($module->attachment_type === 'video')
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-6 py-4">
                            <h2 class="text-xl font-bold text-white flex items-center">
                                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z">
                                    </path>
                                </svg>
                                Video Pembelajaran
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="bg-gray-900 rounded-lg overflow-hidden" style="aspect-ratio: 16/9;">
                                @php
                                    $videoUrl = $module->attachment_url;
                                    // Check if YouTube
                                    if (
                                        strpos($videoUrl, 'youtube.com') !== false ||
                                        strpos($videoUrl, 'youtu.be') !== false
                                    ) {
                                        // Extract video ID
                                        preg_match(
                                            '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
                                            $videoUrl,
                                            $matches,
                                        );
                                        $videoId = $matches[1] ?? null;
                                        if ($videoId) {
                                            $embedUrl = "https://www.youtube.com/embed/{$videoId}";
                                        } else {
                                            $embedUrl = $videoUrl;
                                        }
                                    } else {
                                        $embedUrl = $videoUrl;
                                    }
                                @endphp
                                <iframe src="{{ $embedUrl }}" class="w-full h-full border-0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                            <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="text-sm text-blue-800">
                                        <p class="font-semibold mb-1">Link Video:</p>
                                        <a href="{{ $module->attachment_url }}" target="_blank"
                                            class="text-blue-600 hover:underline break-all">
                                            {{ $module->attachment_url }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Navigation Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Navigasi Cepat
                        </h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('courses.show', $module->kelas_id) }}"
                            class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg hover:from-blue-100 hover:to-purple-100 transition group">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="bg-gradient-to-br from-blue-500 to-purple-600 p-2 rounded-lg text-white group-hover:scale-110 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-700">Kembali ke Kelas</span>
                            </div>
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600 group-hover:translate-x-1 transition"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </a>

                        <a href="{{ route('assignments.index') }}"
                            class="flex items-center justify-between p-3 bg-gradient-to-r from-green-50 to-teal-50 rounded-lg hover:from-green-100 hover:to-teal-100 transition group">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="bg-gradient-to-br from-green-500 to-teal-600 p-2 rounded-lg text-white group-hover:scale-110 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-700">Lihat Tugas</span>
                            </div>
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600 group-hover:translate-x-1 transition"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Course Modules List -->
                @if ($module->course->modules->count() > 1)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                Modul Lainnya
                            </h3>
                        </div>
                        <div class="p-4 space-y-2 max-h-96 overflow-y-auto">
                            @foreach ($module->course->modules->sortBy('order') as $otherModule)
                                @if ($otherModule->id === $module->id)
                                    <div
                                        class="p-3 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg text-white">
                                        <div class="flex items-center space-x-3">
                                            <div
                                                class="flex-shrink-0 w-8 h-8 bg-white bg-opacity-30 rounded-lg flex items-center justify-center font-bold">
                                                {{ $otherModule->order }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-semibold truncate">{{ $otherModule->title }}</p>
                                                <p class="text-xs text-blue-100">Sedang Dibaca</p>
                                            </div>
                                            @if ($otherModule->attachment_type)
                                                <div class="flex-shrink-0">
                                                    @if ($otherModule->attachment_type === 'pdf')
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                    @elseif($otherModule->attachment_type === 'video')
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path
                                                                d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z">
                                                            </path>
                                                        </svg>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ route('modules.show', $otherModule->id) }}"
                                        class="block p-3 hover:bg-gray-50 rounded-lg transition group">
                                        <div class="flex items-center space-x-3">
                                            <div
                                                class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg flex items-center justify-center font-bold text-gray-700 group-hover:from-blue-500 group-hover:to-purple-600 group-hover:text-white transition">
                                                {{ $otherModule->order }}
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p
                                                    class="font-semibold text-gray-700 group-hover:text-blue-600 truncate">
                                                    {{ $otherModule->title }}</p>
                                            </div>
                                            @if ($otherModule->attachment_type)
                                                <div class="flex-shrink-0 text-gray-400 group-hover:text-blue-600">
                                                    @if ($otherModule->attachment_type === 'pdf')
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                    @elseif($otherModule->attachment_type === 'video')
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path
                                                                d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z">
                                                            </path>
                                                        </svg>
                                                    @endif
                                                </div>
                                            @endif
                                            <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-600 flex-shrink-0"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Course Info Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Informasi Kelas
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-start space-x-3">
                            <div
                                class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Modul</p>
                                <p class="text-lg font-bold text-gray-900">{{ $module->course->modules->count() }}
                                    Modul</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div
                                class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-green-500 to-teal-600 rounded-lg flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total Tugas</p>
                                <p class="text-lg font-bold text-gray-900">{{ $module->course->assignments->count() }}
                                    Tugas</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div
                                class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Peserta</p>
                                <p class="text-lg font-bold text-gray-900">{{ $module->course->enrollments->count() }}
                                    Mahasiswa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
