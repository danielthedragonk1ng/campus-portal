<!doctype html>
<html lang="id" class="transition-colors duration-300">
<head>
    <meta charset="utf-8">
    <title>Campus Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="flex flex-col min-h-screen bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100 transition-colors duration-500">
    <x-navbar />

    <main class="flex-grow container mx-auto py-6">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
