@extends('layouts.app')

@section('content')
<div class="text-center mb-8 transition-colors duration-300">
    <h2 class="text-3xl font-bold mb-2 text-gray-800 dark:text-gray-100">
        Selamat Datang di Departemen Teknik Elektro
    </h2>
    <p class="text-gray-600 dark:text-gray-300">
        Platform portal mahasiswa berbasis Laravel Blade.
    </p>
</div>

<div class="max-w-6xl mx-auto transition-colors duration-300">
    {{-- ALERT SUKSES --}}
    <div class="bg-green-700 text-white rounded-lg px-4 py-3 mb-8 flex items-center justify-center shadow-md">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4M7 12a5 5 0 1110 0 5 5 0 01-10 0z" />
        </svg>
        Sistem berhasil dimuat! Selamat menggunakan <span class="font-semibold ml-1">Campus Portal</span>.
    </div>

    {{-- GRID FITUR --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Akademik --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow hover:shadow-lg 
                    text-gray-900 dark:text-white flex flex-col gap-2 transition-all duration-300">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-layer-group text-2xl text-blue-600 dark:text-blue-400"></i>
                <span class="font-bold text-lg">Akademik</span>
            </div>
            <p class="text-gray-600 dark:text-gray-300">
                Informasi jadwal kuliah, nilai mahasiswa, dan kalender akademik.
            </p>
        </div>

        {{-- Berita Kampus --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow hover:shadow-lg 
                    text-gray-900 dark:text-white flex flex-col gap-2 transition-all duration-300">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-newspaper text-2xl text-blue-600 dark:text-blue-400"></i>
                <span class="font-bold text-lg">Berita Kampus</span>
            </div>
            <p class="text-gray-600 dark:text-gray-300">
                Kegiatan terbaru, pengumuman penting, dan informasi kampus.
            </p>
        </div>

        {{-- Organisasi --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow hover:shadow-lg 
                    text-gray-900 dark:text-white flex flex-col gap-2 transition-all duration-300">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-university text-2xl text-blue-600 dark:text-blue-400"></i>
                <span class="font-bold text-lg">Organisasi</span>
            </div>
            <p class="text-gray-600 dark:text-gray-300">
                Daftar UKM, komunitas mahasiswa, dan kegiatan organisasi.
            </p>
        </div>

        {{-- Perpustakaan --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow hover:shadow-lg 
                    text-gray-900 dark:text-white flex flex-col gap-2 transition-all duration-300">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-book text-2xl text-blue-600 dark:text-blue-400"></i>
                <span class="font-bold text-lg">Perpustakaan</span>
            </div>
            <p class="text-gray-600 dark:text-gray-300">
                Akses katalog buku, jurnal, dan sumber belajar digital.
            </p>
        </div>

        {{-- Laboratorium --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow hover:shadow-lg 
                    text-gray-900 dark:text-white flex flex-col gap-2 transition-all duration-300">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-flask text-2xl text-blue-600 dark:text-blue-400"></i>
                <span class="font-bold text-lg">Laboratorium</span>
            </div>
            <p class="text-gray-600 dark:text-gray-300">
                Jadwal praktikum dan reservasi fasilitas laboratorium.
            </p>
        </div>

        {{-- Konseling --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow hover:shadow-lg 
                    text-gray-900 dark:text-white flex flex-col gap-2 transition-all duration-300">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-briefcase text-2xl text-blue-600 dark:text-blue-400"></i>
                <span class="font-bold text-lg">Konseling</span>
            </div>
            <p class="text-gray-600 dark:text-gray-300">
                Layanan konsultasi akademik dan pengembangan karir.
            </p>
        </div>
    </div>
</div>
@endsection

