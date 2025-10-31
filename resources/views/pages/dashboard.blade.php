@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8 space-y-8">

    <!-- Header Section -->
    <div class="text-center">
        <h1 class="text-3xl font-bold text-blue-700 dark:text-blue-400">Dashboard Mahasiswa</h1>
        <p class="text-gray-600 dark:text-gray-300 mt-2">Statistik dan informasi akademik Anda</p>
    </div>

    <!-- Data Dummy Alert -->
    <div class="bg-yellow-100 border-l-4 border-yellow-400 text-yellow-800 px-4 py-2 rounded shadow-sm flex items-center gap-2 max-w-2xl mx-auto">
        <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
        </svg>
        <span>Data berikut adalah data dummy untuk keperluan demonstrasi.</span>
    </div>

    <!-- Statistik dan Aktivitas -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Stats Section -->
        <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- IPK -->
            <div class="bg-blue-600 text-white p-6 rounded-lg shadow flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-lg">IPK Semester Ini</h3>
                    <span class="bg-white/20 rounded-full p-2"><i class="fas fa-graduation-cap"></i></span>
                </div>
                <p class="text-3xl font-bold">3.85</p>
                <p class="text-sm text-blue-100 mt-2">IPK Semester Ini</p>
            </div>

            <!-- SKS -->
            <div class="bg-green-500 text-white p-6 rounded-lg shadow flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-lg">Total SKS</h3>
                    <span class="bg-white/20 rounded-full p-2"><i class="fas fa-book"></i></span>
                </div>
                <p class="text-3xl font-bold">142</p>
                <p class="text-sm text-green-100 mt-2">SKS Ditempuh</p>
            </div>

            <!-- Mata Kuliah Aktif -->
            <div class="bg-purple-500 text-white p-6 rounded-lg shadow flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-lg">Mata Kuliah Aktif</h3>
                    <span class="bg-white/20 rounded-full p-2"><i class="fas fa-book-open"></i></span>
                </div>
                <p class="text-3xl font-bold">8</p>
                <p class="text-sm text-purple-100 mt-2">Semester Ini</p>
            </div>

            <!-- Presensi -->
            <div class="bg-orange-500 text-white p-6 rounded-lg shadow flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-lg">Kehadiran</h3>
                    <span class="bg-white/20 rounded-full p-2"><i class="fas fa-calendar-check"></i></span>
                </div>
                <p class="text-3xl font-bold">95%</p>
                <p class="text-sm text-orange-100 mt-2">Semester Ini</p>
            </div>
        </div>

        <!-- Aktivitas Terkini -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-100 dark:border-gray-700">
            <h3 class="text-blue-600 dark:text-blue-400 font-semibold mb-3">Aktivitas Terkini</h3>

            <div class="mb-3">
                <p class="text-gray-900 dark:text-gray-100 font-medium">Pengumpulan Tugas Web Programming</p>
                <p class="text-gray-700 dark:text-gray-300 text-sm">Deadline: 30 Oktober 2025</p>
            </div>

            <div class="mb-3">
                <p class="text-gray-900 dark:text-gray-100 font-medium">Quiz Database Systems</p>
                <p class="text-gray-700 dark:text-gray-300 text-sm">Nilai: 88/100</p>
            </div>

            <div>
                <p class="text-gray-900 dark:text-gray-100 font-medium">Praktikum IoT</p>
                <p class="text-gray-700 dark:text-gray-300 text-sm">Jadwal: Senin, 10:00 - 12:00</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
        <!-- IPK Chart -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">IPK per Semester</h3>
            <div class="relative w-full h-64">
                <canvas id="ipkChart" class="w-full h-full"></canvas>
            </div>
        </div>

        <!-- Grade Chart -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Distribusi Nilai</h3>
            <div class="relative w-full h-64">
                <canvas id="gradeChart" class="w-full h-full"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection
