<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $barang->nama }} - Inventra</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'on-surface': '#151c27',
                        'primary-fixed': '#deed4a',
                        'background': '#f9f9ff',
                        'secondary': '#006a68',
                        'secondary-container': '#92efed',
                        'tertiary': '#556160',
                        'tertiary-container': '#e2eeed',
                        'surface-container': '#e7eefe',
                        'surface-container-low': '#f0f3ff',
                        'surface-container-high': '#e2e8f8',
                        'error': '#ba1a1a',
                        'error-container': '#ffdad6',
                    },
                    fontFamily: {
                        jakarta: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    borderRadius: {
                        DEFAULT: '1rem',
                    },
                }
            }
        };
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overscroll-behavior: none;
        }

        body.modal-open {
            overflow: hidden;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        #discovery-modal,
        #damage-modal {
            transition: opacity 180ms ease;
        }

        #discovery-modal.hidden,
        #damage-modal.hidden {
            display: none;
        }

        #discovery-modal .modal-card,
        #damage-modal .modal-card {
            animation: modal-enter 220ms ease-out;
        }

        @keyframes modal-enter {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>

@php
    $fotoBarang = $barang->foto
        ? \Illuminate\Support\Facades\Storage::url($barang->foto)
        : null;

    $fotoPic = $barang->pic?->foto
        ? \Illuminate\Support\Facades\Storage::url($barang->pic->foto)
        : null;

    $kondisiBarang = $barang->kondisi ?? 'Belum diketahui';
    $kondisiBaik = strtolower($kondisiBarang) === 'baik';
    $unitKerjaNama = $barang->unitKerja?->nama ?? $barang->pic?->unitKerja?->nama;
@endphp

<body class="min-h-full text-on-surface bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#EFF1D7] via-[#D7E5E1] to-[#C9D8DE] bg-fixed selection:bg-secondary-container">

    <!-- Header -->
    <header class="fixed top-0 inset-x-0 z-40 pointer-events-none">
        <div class="h-20 max-w-3xl mx-auto px-4 sm:px-6 flex items-center justify-between pointer-events-auto">

            <div class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-xl px-4 py-2 rounded-full shadow-sm border border-white">
                <a href="{{ route('home') }}" class="flex items-center gap-1 no-underline">
                    <span class="text-lg font-extrabold tracking-tight text-on-surface">
                        Inventra<span class="text-[#5c6300]">.</span>
                    </span>
                </a>

                <span class="inline-flex items-center px-2 py-1 rounded-full bg-secondary-container/40 text-secondary text-[10px] font-bold tracking-wide uppercase">
                    Akses Publik QR
                </span>
            </div>

            <nav class="hidden sm:flex items-center gap-4 bg-white/70 backdrop-blur-xl px-4 py-2 rounded-full shadow-sm border border-white">
                <a
                    href="#informasi-barang"
                    id="nav-scan-link"
                    class="text-sm font-bold text-secondary transition-colors no-underline"
                >
                    Pindai Barang
                </a>

                <a
                    href="#aksi-laporan"
                    id="header-discovery-link"
                    class="text-sm font-semibold text-[#474835] hover:text-secondary transition-colors no-underline"
                >
                    Lapor Penemuan
                </a>

                <a
                    href="#aksi-laporan"
                    id="header-report-link"
                    class="text-sm font-semibold text-[#474835] hover:text-secondary transition-colors no-underline"
                >
                    Lapor Kerusakan
                </a>
            </nav>
        </div>
    </header>

    <main class="w-full pt-20" id="informasi-barang">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
            <div class="w-full max-w-[740px] mx-auto flex flex-col gap-6">

                <!-- Verified Badge -->
                <div class="flex items-center justify-center">
                    <div class="inline-flex items-center gap-2 bg-white/90 backdrop-blur-md px-4 py-2 rounded-full shadow-sm text-secondary">
                        <span class="material-symbols-outlined text-base">verified</span>
                        <span class="text-[10px] sm:text-xs tracking-wider uppercase font-bold">
                            Akses Publik QR Code • Terverifikasi Resmi Sistem Inventra
                        </span>
                    </div>
                </div>

                <!-- Main Card -->
                <article class="relative bg-white rounded-[28px] p-4 sm:p-8 shadow-[0_4px_25px_-4px_rgba(0,106,104,0.08)] flex flex-col gap-6 overflow-hidden">

                    <!-- Validation Error -->
                    @if ($errors->any())
                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700">
                            <span class="material-symbols-outlined">error</span>
                            <div>
                                <p class="font-bold text-sm">Laporan belum berhasil dikirim.</p>
                                <ul class="list-disc pl-4 mt-1 text-xs space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Meta Information -->
                    <div class="flex flex-col-reverse sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-[#474835] text-xs font-semibold">
                                <span class="material-symbols-outlined text-sm">devices</span>
                                {{ $barang->kategori?->nama ?? 'Tanpa Kategori' }}
                            </span>

                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-high text-on-surface text-xs font-bold tracking-wide">
                                {{ $barang->kode_inventaris }}
                            </span>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-secondary-container/40 text-[#00201f] text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-secondary"></span>
                            Jenis Penggunaan: {{ $barang->jenis_penggunaan ?? 'Individu' }}
                        </span>
                    </div>

                    <!-- Asset Title -->
                    <div class="flex flex-col gap-1">
                        <span class="text-[10px] font-bold text-tertiary uppercase tracking-widest">
                            Identifikasi Fisik Perangkat
                        </span>

                        <h1 class="text-2xl sm:text-[28px] leading-tight font-extrabold text-on-surface tracking-tight">
                            {{ $barang->nama }}
                        </h1>

                        @if ($barang->lokasi_penempatan || $unitKerjaNama)
                            <p class="text-sm text-[#474835] mt-1">
                                @if ($barang->lokasi_penempatan)
                                    {{ $barang->lokasi_penempatan }}
                                @endif

                                @if ($barang->lokasi_penempatan && $unitKerjaNama)
                                    •
                                @endif

                                @if ($unitKerjaNama)
                                    {{ $unitKerjaNama }}
                                @endif
                            </p>
                        @endif
                    </div>

                    <!-- Asset Photo -->
                    <div class="relative w-full rounded-2xl bg-surface-container-low overflow-hidden aspect-[16/9] flex items-center justify-center group">
                        @if ($fotoBarang)
                            <img
                                src="{{ $fotoBarang }}"
                                alt="Foto {{ $barang->nama }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                        @else
                            <div class="flex flex-col items-center justify-center gap-3 text-tertiary">
                                <span class="material-symbols-outlined text-6xl">devices</span>
                                <span class="text-sm font-semibold">Foto barang belum tersedia</span>
                            </div>
                        @endif

                        <div class="absolute bottom-3 left-3 bg-white/85 backdrop-blur-md px-3 py-1.5 rounded-full flex items-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined text-base text-secondary">photo_camera</span>
                            <span class="text-[10px] font-bold text-on-surface">Foto Barang</span>
                        </div>
                    </div>

                    <!-- Operational Status -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div class="bg-surface-container-low p-3 rounded-xl flex flex-col gap-1">
                            <span class="text-[10px] font-bold text-tertiary">Kode Inventaris</span>
                            <span class="text-sm font-bold text-on-surface truncate">
                                {{ $barang->kode_inventaris }}
                            </span>
                        </div>

                        <div class="p-3 rounded-xl flex flex-col gap-1 {{ $kondisiBaik ? 'bg-secondary-container/30' : 'bg-amber-50' }}">
                            <span class="text-[10px] font-bold {{ $kondisiBaik ? 'text-secondary' : 'text-amber-700' }}">
                                Kondisi Barang
                            </span>

                            <span class="text-sm font-bold flex items-center gap-1.5 {{ $kondisiBaik ? 'text-secondary' : 'text-amber-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $kondisiBaik ? 'bg-secondary' : 'bg-amber-600' }}"></span>
                                {{ $kondisiBarang }}
                            </span>
                        </div>
                    </div>

                    <!-- Public Context Callout -->
                    <div class="bg-tertiary-container/40 p-4 rounded-2xl flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary text-[22px] shrink-0 mt-0.5">
                            find_in_page
                        </span>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm font-bold text-on-surface">
                                Menemukan barang ini tercecer atau tertinggal?
                            </span>

                            <p class="text-xs leading-relaxed text-[#474835] m-0">
                                Kirimkan laporan penemuan melalui formulir resmi Inventra tanpa perlu login. Laporan akan tercatat dan diteruskan kepada penanggung jawab barang serta unit kerja terkait.
                            </p>
                        </div>
                    </div>

                    <!-- PIC Identity Panel (Tanpa Data Kontak Privat) -->
                    <section class="bg-surface-container-low rounded-2xl p-4 sm:p-6 flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] tracking-wider text-tertiary uppercase font-extrabold">
                                Penanggung Jawab Resmi (PIC)
                            </span>

                            <span class="inline-flex items-center gap-1 text-secondary text-[10px] font-bold">
                                <span class="material-symbols-outlined text-sm">shield_lock</span>
                                Identitas Publik Terlindungi
                            </span>
                        </div>

                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-4 rounded-xl shadow-sm">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="relative w-14 h-14 rounded-full overflow-hidden shrink-0 bg-surface-container-high flex items-center justify-center">
                                    @if ($fotoPic)
                                        <img
                                            src="{{ $fotoPic }}"
                                            alt="Foto {{ $barang->pic->name }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <span class="material-symbols-outlined text-3xl text-tertiary">
                                            person
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-col min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="text-base font-bold text-on-surface">
                                            {{ $barang->pic?->name ?? 'Belum ditentukan' }}
                                        </span>

                                        @if ($barang->pic)
                                            <span class="material-symbols-outlined text-secondary text-lg">
                                                check_circle
                                            </span>
                                        @endif
                                    </div>

                                    <span class="text-xs text-[#474835]">
                                        {{ $barang->pic?->jabatan ?? 'Penanggung jawab barang' }}
                                    </span>

                                    @if ($unitKerjaNama)
                                        <span class="text-xs text-tertiary mt-0.5">
                                            {{ $unitKerjaNama }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if ($unitKerjaNama)
                                <div class="w-full sm:w-auto flex items-center gap-2 bg-surface-container px-3.5 py-2.5 rounded-xl">
                                    <span class="material-symbols-outlined text-secondary text-xl">business</span>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-bold text-tertiary">
                                            Unit Kerja
                                        </span>
                                        <span class="text-xs font-bold text-on-surface mt-0.5">
                                            {{ $unitKerjaNama }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-start gap-2 text-tertiary">
                            <span class="material-symbols-outlined text-base shrink-0">info</span>
                            <p class="text-xs leading-relaxed m-0">
                                Demi privasi, nomor telepon dan kontak pribadi staf tidak ditampilkan pada halaman publik. Gunakan tombol Laporan Penemuan di bawah untuk memberitahu penanggung jawab.
                            </p>
                        </div>
                    </section>

                    <!-- Action Buttons -->
                    <div id="aksi-laporan" class="flex flex-col gap-2 pt-1 scroll-mt-28">
                        <button
                            type="button"
                            id="btn-report-discovery"
                            class="w-full bg-[#e7f653] text-[#1a1d00] py-4 px-6 rounded-full flex items-center justify-center gap-3 text-sm font-extrabold shadow-sm hover:brightness-95 active:scale-[0.99] transition-all cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-2xl">assignment_turned_in</span>
                            <span>Laporkan Penemuan Barang</span>
                        </button>

                        <p class="text-xs text-tertiary text-center px-4 m-0">
                            Isi nama Anda, lokasi penemuan, dan keterangan agar staf penanggung jawab menerima notifikasi.
                        </p>

                        <button
                            type="button"
                            id="btn-report-damage"
                            class="w-full bg-surface-container-low text-error hover:bg-red-50 py-3.5 px-6 rounded-full flex items-center justify-center gap-2 mt-2 text-sm font-bold transition-all cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-xl">warning</span>
                            <span>Laporkan Kerusakan Fisik / Gangguan</span>
                        </button>
                    </div>
                </article>

                <!-- Security & Token Footer -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 px-4 text-center sm:text-left text-tertiary">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base">fingerprint</span>
                        <span class="text-xs">
                            Token Verifikasi Publik:
                            <span class="font-semibold text-on-surface font-mono">
                                {{ $barang->qr_token }}
                            </span>
                        </span>
                    </div>

                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-base text-secondary">check_circle</span>
                        <span class="text-xs">
                            Tidak memerlukan login akun • Terbuka untuk umum
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full mt-auto py-8" id="bantuan-it">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
            <p class="text-xs text-[#474835] m-0">
                Inventra — Sistem Inventaris Barang Unit Kerja Berbasis QR Code
            </p>

            <div class="text-xs text-secondary inline-flex items-center gap-1 font-bold">
                <span class="material-symbols-outlined text-sm">verified_user</span>
                Pelaporan Publik Terverifikasi
            </div>
        </div>
    </footer>

    <!-- Discovery Report Modal -->
    <div
        id="discovery-modal"
        class="hidden fixed inset-0 z-[60] items-center justify-center p-4 sm:p-6 overflow-y-auto backdrop-blur-md bg-[#151c27]/40"
        aria-hidden="true"
    >
        <div class="absolute inset-0" id="discovery-modal-backdrop"></div>

        <section
            class="modal-card relative z-10 w-full max-w-xl bg-white rounded-[28px] shadow-2xl overflow-hidden my-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="discovery-modal-title"
        >
            <div class="p-5 sm:p-7">
                <!-- Modal Header -->
                <div class="flex items-start justify-between gap-4">
                    <div class="flex flex-col gap-2">
                        <span class="inline-flex items-center gap-1.5 w-fit px-3 py-1 rounded-full bg-secondary-container/40 text-secondary text-[10px] font-bold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-sm">public</span>
                            Laporan Penemuan Publik
                        </span>

                        <h2 id="discovery-modal-title" class="text-xl sm:text-2xl font-extrabold tracking-tight text-on-surface">
                            Laporkan Penemuan Barang
                        </h2>

                        <p class="text-xs sm:text-sm leading-relaxed text-tertiary">
                            Sampaikan lokasi dan keterangan penemuan barang ini agar penanggung jawab dapat segera menindaklanjuti.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="close-discovery-modal"
                        class="shrink-0 w-10 h-10 rounded-full bg-surface-container-low hover:bg-surface-container-high flex items-center justify-center text-tertiary transition-colors"
                        aria-label="Tutup modal laporan penemuan"
                    >
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Modal Form -->
                <form
                    id="discovery-report-form"
                    action="{{ route('publik.barang.laporan-penemuan', $barang->qr_token) }}"
                    method="POST"
                    class="mt-6 flex flex-col gap-4"
                >
                    @csrf
                    <input type="hidden" name="form_type" value="penemuan">

                    <div class="flex flex-col gap-1.5">
                        <label for="nama_penemu" class="text-sm font-bold text-on-surface">
                            Nama Penemu <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_penemu"
                            id="nama_penemu"
                            required
                            maxlength="150"
                            value="{{ old('nama_penemu') }}"
                            placeholder="Contoh: Budi Santoso"
                            class="w-full px-4 py-3 rounded-2xl bg-[#f8fafc] border border-[#dce3e8] text-sm text-on-surface outline-none placeholder:text-[#929ba5] focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all"
                        >
                        @error('nama_penemu')
                            <p class="text-xs text-error m-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="lokasi_penemuan" class="text-sm font-bold text-on-surface">
                            Lokasi Penemuan <span class="text-error">*</span>
                        </label>
                        <input
                            type="text"
                            name="lokasi_penemuan"
                            id="lokasi_penemuan"
                            required
                            maxlength="255"
                            value="{{ old('lokasi_penemuan') }}"
                            placeholder="Contoh: Ruang Rapat Lantai 2 dekat resepsionis"
                            class="w-full px-4 py-3 rounded-2xl bg-[#f8fafc] border border-[#dce3e8] text-sm text-on-surface outline-none placeholder:text-[#929ba5] focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all"
                        >
                        @error('lokasi_penemuan')
                            <p class="text-xs text-error m-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="keterangan" class="text-sm font-bold text-on-surface">
                            Keterangan Tambahan
                        </label>
                        <textarea
                            name="keterangan"
                            id="keterangan"
                            rows="4"
                            maxlength="2000"
                            placeholder="Tambahkan catatan kondisi barang atau titik penitipan sementara (opsional)..."
                            class="w-full min-h-[110px] p-4 rounded-2xl bg-[#f8fafc] border border-[#dce3e8] text-sm text-on-surface outline-none resize-y placeholder:text-[#929ba5] focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all"
                        >{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <p class="text-xs text-error m-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-start gap-2 p-3 rounded-xl bg-surface-container-low">
                        <span class="material-symbols-outlined text-secondary text-lg shrink-0">info</span>
                        <p class="text-[11px] leading-relaxed text-tertiary m-0">
                            Laporan penemuan disimpan tanpa perlu login dan langsung mengirimkan notifikasi kepada penanggung jawab barang.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-1">
                        <button
                            type="button"
                            id="cancel-discovery-modal"
                            class="w-full sm:w-auto px-6 py-3 rounded-full text-sm font-bold text-tertiary hover:bg-surface-container-low transition-colors"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            id="submit-discovery-report"
                            class="w-full sm:w-auto px-6 py-3 rounded-full bg-[#e7f653] text-[#1a1d00] text-sm font-extrabold flex items-center justify-center gap-2 hover:brightness-95 active:scale-[0.98] transition-all cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-lg">send</span>
                            Kirim Laporan Penemuan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- Damage Report Modal -->
    <div
        id="damage-modal"
        class="hidden fixed inset-0 z-[60] items-center justify-center p-4 sm:p-6 overflow-y-auto backdrop-blur-md bg-[#151c27]/40"
        aria-hidden="true"
    >
        <div class="absolute inset-0" id="damage-modal-backdrop"></div>

        <section
            class="modal-card relative z-10 w-full max-w-xl bg-white rounded-[28px] shadow-2xl overflow-hidden my-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="damage-modal-title"
        >
            <div class="p-5 sm:p-7">
                <!-- Modal Header -->
                <div class="flex items-start justify-between gap-4">
                    <div class="flex flex-col gap-2">
                        <span class="inline-flex items-center gap-1.5 w-fit px-3 py-1 rounded-full bg-secondary-container/40 text-secondary text-[10px] font-bold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-sm">public</span>
                            Laporan Publik
                        </span>

                        <h2 id="damage-modal-title" class="text-xl sm:text-2xl font-extrabold tracking-tight text-on-surface">
                            Laporkan Kerusakan
                        </h2>

                        <p class="text-xs sm:text-sm leading-relaxed text-tertiary">
                            Bantu kami menjaga kondisi inventaris. Sampaikan kerusakan atau gangguan yang Anda temukan pada barang ini.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="close-damage-modal"
                        class="shrink-0 w-10 h-10 rounded-full bg-surface-container-low hover:bg-surface-container-high flex items-center justify-center text-tertiary transition-colors"
                        aria-label="Tutup modal"
                    >
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Asset Summary -->
                <div class="mt-6 p-3 rounded-2xl bg-surface-container-low flex items-center gap-3">
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-surface-container-high shrink-0 flex items-center justify-center">
                        @if ($fotoBarang)
                            <img
                                src="{{ $fotoBarang }}"
                                alt="Foto {{ $barang->nama }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="material-symbols-outlined text-3xl text-tertiary">devices</span>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            <span class="text-[10px] font-bold text-secondary">
                                {{ $barang->kode_inventaris }}
                            </span>

                            <span class="w-1 h-1 rounded-full bg-tertiary"></span>

                            <span class="text-[10px] text-tertiary">
                                {{ $barang->kategori?->nama ?? 'Tanpa Kategori' }}
                            </span>
                        </div>

                        <p class="text-sm font-bold text-on-surface truncate">
                            {{ $barang->nama }}
                        </p>

                        <p class="text-[11px] text-tertiary truncate mt-0.5">
                            {{ $barang->lokasi_penempatan ?: 'Lokasi belum ditentukan' }}
                            @if ($unitKerjaNama)
                                • {{ $unitKerjaNama }}
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Modal Form -->
                <form
                    id="damage-report-form"
                    action="{{ route('publik.barang.laporan-kerusakan', $barang->qr_token) }}"
                    method="POST"
                    class="mt-6 flex flex-col gap-4"
                >
                    @csrf
                    <input type="hidden" name="form_type" value="kerusakan">

                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-3">
                            <label for="deskripsi" class="text-sm font-bold text-on-surface">
                                Deskripsi Kerusakan
                            </label>

                            <span class="text-[10px] font-semibold text-tertiary">
                                Wajib diisi
                            </span>
                        </div>

                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            required
                            minlength="10"
                            maxlength="2000"
                            rows="5"
                            placeholder="Ceritakan kerusakan yang Anda temukan, misalnya layar retak, perangkat tidak menyala, atau bagian tertentu yang rusak..."
                            class="w-full min-h-[140px] p-4 rounded-2xl bg-[#f8fafc] border border-[#dce3e8] text-sm text-on-surface outline-none resize-y placeholder:text-[#929ba5] focus:border-secondary focus:ring-2 focus:ring-secondary/10 transition-all"
                        >{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <p class="text-xs text-error m-0">{{ $message }}</p>
                        @enderror

                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[11px] text-tertiary m-0">
                                Minimal 10 dan maksimal 2.000 karakter.
                            </p>

                            <span id="char-counter" class="text-[11px] font-semibold text-tertiary tabular-nums">
                                {{ mb_strlen(old('deskripsi', '')) }}/2.000
                            </span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2 p-3 rounded-xl bg-surface-container-low">
                        <span class="material-symbols-outlined text-secondary text-lg shrink-0">info</span>
                        <p class="text-[11px] leading-relaxed text-tertiary m-0">
                            Laporan akan disimpan dan diteruskan kepada pengelola inventaris untuk ditindaklanjuti. Anda tidak perlu masuk menggunakan akun.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-1">
                        <button
                            type="button"
                            id="cancel-damage-modal"
                            class="w-full sm:w-auto px-6 py-3 rounded-full text-sm font-bold text-tertiary hover:bg-surface-container-low transition-colors"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            id="submit-damage-report"
                            class="w-full sm:w-auto px-6 py-3 rounded-full bg-[#e7f653] text-[#1a1d00] text-sm font-extrabold flex items-center justify-center gap-2 hover:brightness-95 active:scale-[0.98] transition-all cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-lg">send</span>
                            Kirim Laporan
                        </button>
                    </div>
                </form>

                <!-- Trust Information -->
                <div class="mt-5 pt-4 border-t border-[#edf0f2] flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-tertiary">
                        <span class="material-symbols-outlined text-sm">verified_user</span>
                        <span class="text-[10px]">Laporan tercatat otomatis oleh sistem</span>
                    </div>

                    <span class="text-[10px] font-semibold text-secondary">
                        {{ $barang->kode_inventaris }}
                    </span>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const discoveryBtn = document.getElementById('btn-report-discovery');
            const headerDiscoveryLink = document.getElementById('header-discovery-link');
            const discoveryModal = document.getElementById('discovery-modal');
            const discoveryModalBackdrop = document.getElementById('discovery-modal-backdrop');
            const closeDiscoveryBtn = document.getElementById('close-discovery-modal');
            const cancelDiscoveryBtn = document.getElementById('cancel-discovery-modal');
            const namaPenemuInput = document.getElementById('nama_penemu');

            const reportBtn = document.getElementById('btn-report-damage');
            const headerReportLink = document.getElementById('header-report-link');
            const scanLink = document.getElementById('nav-scan-link');

            const modal = document.getElementById('damage-modal');
            const modalBackdrop = document.getElementById('damage-modal-backdrop');
            const closeBtn = document.getElementById('close-damage-modal');
            const cancelBtn = document.getElementById('cancel-damage-modal');

            const description = document.getElementById('deskripsi');
            const charCounter = document.getElementById('char-counter');

            const activeClass = ['text-secondary', 'font-bold'];
            const inactiveClass = ['text-[#474835]', 'font-semibold'];

            function setActiveNav(activeLink) {
                [scanLink, headerDiscoveryLink, headerReportLink].forEach(link => {
                    if (!link) return;

                    link.classList.remove(...activeClass);
                    link.classList.add(...inactiveClass);
                });

                if (activeLink) {
                    activeLink.classList.remove(...inactiveClass);
                    activeLink.classList.add(...activeClass);
                }
            }

            function openDiscoveryModal(activeLink = headerDiscoveryLink) {
                closeDamageModal();
                discoveryModal.classList.remove('hidden');
                discoveryModal.classList.add('flex');
                discoveryModal.setAttribute('aria-hidden', 'false');

                document.body.classList.add('modal-open');
                setActiveNav(activeLink);

                window.setTimeout(() => {
                    if (namaPenemuInput) namaPenemuInput.focus();
                }, 100);
            }

            function closeDiscoveryModal() {
                discoveryModal.classList.add('hidden');
                discoveryModal.classList.remove('flex');
                discoveryModal.setAttribute('aria-hidden', 'true');

                document.body.classList.remove('modal-open');
            }

            function openDamageModal(activeLink = headerReportLink) {
                closeDiscoveryModal();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                document.body.classList.add('modal-open');
                setActiveNav(activeLink);

                window.setTimeout(() => {
                    if (description) description.focus();
                }, 100);
            }

            function closeDamageModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');

                document.body.classList.remove('modal-open');
            }

            function updateCharacterCount() {
                const count = description.value.length;

                charCounter.textContent = count.toLocaleString('id-ID') + '/2.000';

                if (count > 2000 || (count > 0 && count < 10)) {
                    charCounter.classList.remove('text-tertiary', 'text-secondary');
                    charCounter.classList.add('text-error');
                } else {
                    charCounter.classList.remove('text-error');
                    charCounter.classList.add('text-tertiary');
                }
            }

            if (discoveryBtn) {
                discoveryBtn.addEventListener('click', function () {
                    openDiscoveryModal();
                });
            }

            if (headerDiscoveryLink) {
                headerDiscoveryLink.addEventListener('click', function (event) {
                    event.preventDefault();
                    openDiscoveryModal();
                });
            }

            if (closeDiscoveryBtn) {
                closeDiscoveryBtn.addEventListener('click', closeDiscoveryModal);
            }

            if (cancelDiscoveryBtn) {
                cancelDiscoveryBtn.addEventListener('click', closeDiscoveryModal);
            }

            if (discoveryModalBackdrop) {
                discoveryModalBackdrop.addEventListener('click', closeDiscoveryModal);
            }

            if (reportBtn) {
                reportBtn.addEventListener('click', function () {
                    openDamageModal();
                });
            }

            if (headerReportLink) {
                headerReportLink.addEventListener('click', function (event) {
                    event.preventDefault();

                    closeDamageModal();
                    closeDiscoveryModal();
                    setActiveNav(headerReportLink);

                    document.getElementById('aksi-laporan').scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', closeDamageModal);
            }

            if (cancelBtn) {
                cancelBtn.addEventListener('click', closeDamageModal);
            }

            if (modalBackdrop) {
                modalBackdrop.addEventListener('click', closeDamageModal);
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    if (!discoveryModal.classList.contains('hidden')) {
                        closeDiscoveryModal();
                    }
                    if (!modal.classList.contains('hidden')) {
                        closeDamageModal();
                    }
                }
            });

            if (scanLink) {
                scanLink.addEventListener('click', function (event) {
                    event.preventDefault();

                    closeDamageModal();
                    closeDiscoveryModal();
                    setActiveNav(scanLink);

                    document.getElementById('informasi-barang').scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            }

            if (description) {
                description.addEventListener('input', updateCharacterCount);
                updateCharacterCount();
            }

            @if ($errors->any())
                @if (old('form_type') === 'kerusakan')
                    openDamageModal();
                @else
                    openDiscoveryModal();
                @endif
            @endif
        })();
    </script>
</body>
</html>
