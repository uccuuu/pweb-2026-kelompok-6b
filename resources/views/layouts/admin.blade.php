
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inventra - Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen font-body-md text-body-md text-on-surface antialiased"
    style="background: linear-gradient(
        to bottom right,
        #B4CAD2 0%,
        #E8EACB 50%,
        #B4CAD2 100%
    );"
>


    @if (
        request()->is('admin/dashboard')
        || request()->is('admin/katalog')
        || request()->is('admin/kategori*')
        || request()->is('admin/unit-kerja*')
        || request()->is('admin/staf*')
        || request()->is('admin/laporan-penemuan*')
        || request()->is('admin/laporan-kerusakan')
    )
        @include('components.admin.header')
    @endif

    @yield('content')

    @include('components.admin.footer')

</body>
</html>
