
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inventra - Portal Staf')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overscroll-behavior: none;
        }

        summary::-webkit-details-marker {
            display: none;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #bdc9c8;
            border-radius: 9999px;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #qr-modal,
            #qr-modal * {
                visibility: visible;
            }

            #qr-modal {
                position: absolute;
                inset: 0;
                display: flex !important;
                background: white !important;
                opacity: 1 !important;
            }

            #qr-modal-content {
                transform: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#C9D8DE] via-[#EFF1D7] to-[#D7E5E1] text-[#151C27] antialiased overflow-x-hidden pb-20 lg:pb-0">

    @unless (request()->routeIs('staf.profil.*'))
        @include('components.staff.header')
    @endunless

    @yield('content')

    @include('components.staff.footer')

    @stack('scripts')
</body>
</html>
