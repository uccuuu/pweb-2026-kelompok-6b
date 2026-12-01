<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pindai QR Barang (Akses Publik) - Inventra</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#C9D8DE] via-[#EFF1D7] to-[#D7E5E1] text-on-surface antialiased">

    <header class="w-full py-5">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 flex items-center justify-between gap-4">
            <a href="{{ route('publik.scan') }}" class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-md px-4 py-2 rounded-full shadow-sm border border-white">
                <span class="text-lg font-extrabold tracking-tight text-on-surface">
                    Inventra<span class="text-[#5c6300]">.</span>
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-container/40 text-secondary text-[10px] font-bold uppercase tracking-wide">
                    Akses Publik
                </span>
            </a>

            <a
                href="{{ route('login') }}"
                class="inline-flex items-center gap-1.5 bg-white/85 hover:bg-white px-4 py-2 rounded-full text-xs font-bold text-secondary shadow-sm transition"
            >
                <span class="material-symbols-outlined text-[18px]">login</span>
                <span>Masuk Staf / Admin</span>
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 sm:px-6 pb-16 pt-4">
        <div class="mb-8 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider text-secondary shadow-sm">
                <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                Tanpa Login • Pelaporan Penemuan Barang
            </span>

            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold tracking-tight text-on-surface">
                Pindai QR atau Cari Barang Inventaris
            </h1>

            <p class="mx-auto mt-2 max-w-2xl text-sm text-on-surface-variant">
                Menemukan barang inventaris kantor? Pindai QR Code pada label barang atau masukkan kode inventaris untuk melihat informasi barang dan mengirim laporan penemuan tanpa perlu login.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
            {{-- Kolom Kiri: Pemindai Kamera --}}
            <section class="lg:col-span-7 rounded-3xl bg-white/95 p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <span class="text-sm font-bold text-on-surface">Pemindai Kamera QR</span>
                    <span id="scanner-status" class="rounded-full bg-surface-container-low px-3 py-1 text-xs font-semibold text-on-surface-variant">
                        Kamera belum aktif
                    </span>
                </div>

                <div id="qr-reader" class="relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-2xl bg-inverse-surface">
                    <div class="relative z-10 flex flex-col items-center px-6 text-center">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 text-secondary-fixed">
                            <span class="material-symbols-outlined text-5xl">qr_code_scanner</span>
                        </div>
                        <p class="text-sm font-bold text-white">Arahkan kamera ke label QR Code barang</p>
                        <p class="mt-1 text-xs text-white/70">Anda juga dapat langsung memindai menggunakan kamera bawaan ponsel.</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    <button
                        id="btn-start-camera"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-full bg-secondary px-5 py-3 text-xs font-bold text-on-secondary shadow-sm hover:opacity-95 transition cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-lg">photo_camera</span>
                        Aktifkan Kamera
                    </button>
                </div>
            </section>

            {{-- Kolom Kanan: Pencarian Manual --}}
            <section class="lg:col-span-5 rounded-3xl bg-white/95 p-6 shadow-sm flex flex-col gap-5">
                <div>
                    <h2 class="text-lg font-extrabold text-on-surface">Cari Manual Kode / Token QR</h2>
                    <p class="mt-1 text-xs text-on-surface-variant leading-relaxed">
                        Jika kamera tidak tersedia, masukkan kode inventaris yang tercetak pada label barang (contoh: <span class="font-mono font-bold text-on-surface">INV-001</span>) atau tempel URL/token QR.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="manual-search-form" action="{{ route('publik.scan.search') }}" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="kode" class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Kode Inventaris / Token QR <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            id="kode"
                            name="kode"
                            value="{{ old('kode') }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: INV-001"
                            class="w-full rounded-2xl border border-outline-variant/50 bg-surface-container-low px-4 py-3 text-sm text-on-surface outline-none focus:border-secondary focus:bg-white focus:ring-2 focus:ring-secondary/20 transition"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-full bg-primary-container py-3.5 px-6 text-sm font-extrabold text-on-primary-fixed shadow-sm hover:brightness-95 transition flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[20px]">search</span>
                        <span>Lihat Informasi Barang</span>
                    </button>
                </form>

                <div class="rounded-2xl bg-surface-container-low p-4 text-xs text-on-surface-variant leading-relaxed">
                    <p class="font-bold text-on-surface mb-1">Privasi Terjaga</p>
                    <p>Halaman publik hanya menampilkan identitas barang, nama penanggung jawab, dan unit kerja. Data kontak pribadi staf tidak ditampilkan.</p>
                </div>
            </section>
        </div>
    </main>

</body>
</html>
