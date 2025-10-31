@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-10">

    {{-- Kartu Tentang --}}
    <div class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 rounded-lg shadow-md p-6 transition-colors duration-500">
        <h1 class="text-2xl font-bold mb-4">Tentang Campus Portal</h1>
        <p class="mb-4">
            Campus Portal adalah sistem informasi terintegrasi yang dirancang untuk memudahkan mahasiswa dalam mengakses layanan akademik dan non-akademik di kampus.
        </p>

        <h2 class="text-xl font-semibold mb-2">Fitur Utama</h2>
        <ul class="list-disc pl-6 mb-4 space-y-1">
            <li>Informasi Akademik (jadwal, nilai, dan kegiatan)</li>
            <li>Berita dan Pengumuman Kampus</li>
            <li>Manajemen Organisasi Mahasiswa</li>
        </ul>

        <h2 class="text-xl font-semibold mb-2">Teknologi</h2>
        <ul class="list-disc pl-6 space-y-1">
            <li>Framework: Laravel</li>
            <li>Frontend: Blade + TailwindCSS</li>
            <li>Asset Bundling: Vite</li>
        </ul>
    </div>

    {{-- Profil Dosen Pengampu --}}
    <div>
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-gray-100">
            Profil Dosen Pengampu
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Dosen 1 --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center transition-colors duration-500">
                <h3 class="font-semibold text-lg mb-3 text-gray-900 dark:text-gray-100">Dr. Ir. Budi Santoso, M.T.</h3>
                <div class="flex justify-center mb-3">
                    <div class="w-16 h-16 rounded-full bg-teal-600 flex items-center justify-center text-white text-xl font-bold">BS</div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">Dosen Senior - Web & UI/UX</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    Aktif meneliti pengembangan sistem informasi berbasis Laravel dan React.
                </p>
                <a href="mailto:budi.santoso@itk.ac.id" class="text-blue-600 dark:text-blue-400 text-sm">
                    budi.santoso@itk.ac.id
                </a>
            </div>

            {{-- Dosen 2 --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center transition-colors duration-500">
                <h3 class="font-semibold text-lg mb-3 text-gray-900 dark:text-gray-100">Ir. Siti Rahmawati, M.Kom.</h3>
                <div class="flex justify-center mb-3">
                    <div class="w-16 h-16 rounded-full bg-teal-600 flex items-center justify-center text-white text-xl font-bold">SR</div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">Dosen - Frontend & Arsitektur</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    Spesialis arsitektur frontend modern; TailwindCSS & Vite.
                </p>
                <a href="mailto:siti.rahmawati@itk.ac.id" class="text-blue-600 dark:text-blue-400 text-sm">
                    siti.rahmawati@itk.ac.id
                </a>
            </div>

            {{-- Dosen 3 --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center transition-colors duration-500">
                <h3 class="font-semibold text-lg mb-3 text-gray-900 dark:text-gray-100">Ir. Andi Prasetyo, M.Cs.</h3>
                <div class="flex justify-center mb-3">
                    <div class="w-16 h-16 rounded-full bg-teal-600 flex items-center justify-center text-white text-xl font-bold">AP</div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">Dosen - Data & Kontrol</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    Berpengalaman dalam data visualization dan pengembangan dashboard analitik.
                </p>
                <a href="mailto:andi.prasetyo@itk.ac.id" class="text-blue-600 dark:text-blue-400 text-sm">
                    andi.prasetyo@itk.ac.id
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
