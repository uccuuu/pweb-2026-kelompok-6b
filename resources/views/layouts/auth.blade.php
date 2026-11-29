<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inventra - Autentikasi')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen font-body-md text-body-md text-on-surface antialiased flex flex-col justify-between"
    style="background: linear-gradient(
        to bottom right,
        #B4CAD2 0%,
        #E8EACB 50%,
        #B4CAD2 100%
    );"
>
    <!-- Header Brand -->
    <header class="w-full px-6 py-6 flex justify-between items-center max-w-6xl mx-auto">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 bg-surface-container-lowest/90 backdrop-blur-md px-5 py-2.5 rounded-full shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)] hover:bg-surface-container-lowest transition-all">
            <span class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-surface">
                Inventra.
            </span>
        </a>
        <span class="text-label-sm font-medium text-tertiary hidden sm:inline-block bg-surface-container-lowest/60 backdrop-blur-sm px-4 py-1.5 rounded-full">
            Sistem Inventaris Berbasis QR Code
        </span>
    </header>

    <!-- Main Content Container -->
    <main class="w-full flex-grow flex items-center justify-center px-4 py-8">
        <div class="w-full @yield('card-width', 'max-w-md')">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-label-md text-tertiary">
        <p>&copy; {{ date('Y') }} Inventra - Unit Kerja Inventaris. Hak Cipta Dilindungi.</p>
    </footer>
</body>
</html>
