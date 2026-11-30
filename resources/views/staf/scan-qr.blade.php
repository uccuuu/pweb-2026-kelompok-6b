
@extends('layouts.staff')

@section('title', 'Scan QR Code - Inventra')

@section('content')
<main class="w-full pt-8">
    <div class="mx-auto max-w-7xl px-6 py-8">

        {{-- Judul Halaman --}}
        <div class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div class="flex flex-col gap-2">
                <div class="inline-flex items-center gap-2 self-start rounded-full bg-secondary/10 px-3.5 py-1 text-label-sm font-bold uppercase tracking-widest text-secondary">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-secondary"></span>
                    Pemindaian Cepat Aset
                </div>

                <h1 class="text-headline-lg font-bold tracking-tight text-on-surface">
                    Scan QR Code Inventaris
                </h1>

                <p class="max-w-2xl text-body-md text-on-surface-variant">
                    Arahkan kamera ke label QR Code pada fisik barang inventaris untuk membuka informasi barang, melihat PIC, atau melaporkan kerusakan.
                </p>
            </div>

            <div class="flex items-center gap-3 self-start rounded-full bg-surface-container-lowest px-4 py-2.5 shadow-sm md:self-auto">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-container text-on-primary-container">
                    <span class="material-symbols-outlined">qr_code_scanner</span>
                </div>
                <div>
                    <p class="text-label-sm uppercase tracking-wider text-on-surface-variant">
                        Status Pemindai
                    </p>
                    <p id="scanner-status" class="text-label-md font-semibold text-on-surface">
                        Kamera belum diaktifkan
                    </p>
                </div>
            </div>
        </div>

        {{-- Bento Grid --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">

            {{-- Kolom Kiri: Kamera --}}
            <section class="flex flex-col gap-6 lg:col-span-7">
                <div class="relative overflow-hidden rounded-2xl bg-surface-container-lowest p-6 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">

                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="h-3 w-3 rounded-full bg-outline"></span>
                            <span class="text-label-lg font-bold text-on-surface">
                                Pemindai Kamera
                            </span>
                        </div>

                        <span class="flex items-center gap-2 rounded-full bg-surface-container-low px-3 py-1.5 text-label-md text-on-surface-variant">
                            <span class="material-symbols-outlined text-lg text-secondary">videocam</span>
                            Kamera Perangkat
                        </span>
                    </div>

                    {{-- Area Kamera --}}
                    <div id="qr-reader" class="relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-xl bg-inverse-surface">

                        <div class="absolute inset-0 bg-[radial-gradient(#95f2f0_1px,transparent_1px)] [background-size:24px_24px] opacity-15"></div>

                        <div class="relative z-10 flex flex-col items-center px-6 text-center">
                            <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-white/10 text-secondary-fixed">
                                <span class="material-symbols-outlined text-6xl">qr_code_scanner</span>
                            </div>

                            <h3 class="text-headline-sm font-bold text-white">
                                Area Pemindaian QR Code
                            </h3>

                            <p class="mt-2 max-w-sm text-body-sm text-white/70">
                                Aktifkan kamera untuk mulai memindai QR Code inventaris barang.
                            </p>
                        </div>

                        {{-- Bingkai Pemindaian --}}
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="relative h-52 w-52 rounded-xl border-2 border-secondary-fixed/70 sm:h-64 sm:w-64">
                                <span class="absolute -left-1 -top-1 h-9 w-9 rounded-tl-xl border-l-4 border-t-4 border-secondary-fixed"></span>
                                <span class="absolute -right-1 -top-1 h-9 w-9 rounded-tr-xl border-r-4 border-t-4 border-secondary-fixed"></span>
                                <span class="absolute -bottom-1 -left-1 h-9 w-9 rounded-bl-xl border-b-4 border-l-4 border-secondary-fixed"></span>
                                <span class="absolute -bottom-1 -right-1 h-9 w-9 rounded-br-xl border-b-4 border-r-4 border-secondary-fixed"></span>
                            </div>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4 z-10 flex justify-center">
                            <span class="rounded-full bg-inverse-surface/85 px-4 py-2 text-label-md text-inverse-on-surface backdrop-blur">
                                Posisikan QR Code di dalam bingkai
                            </span>
                        </div>
                    </div>

                    {{-- Kontrol Kamera --}}
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                        <button
                            id="btn-start-camera"
                            type="button"
                            class="flex items-center gap-2 rounded-full bg-primary px-5 py-3 text-label-md font-bold text-on-primary transition hover:opacity-90"
                        >
                            <span class="material-symbols-outlined text-lg">photo_camera</span>
                            Aktifkan Kamera
                        </button>

                        <button
                            type="button"
                            disabled
                            class="flex cursor-not-allowed items-center gap-2 rounded-full bg-surface-container-low px-4 py-3 text-label-md text-on-surface-variant opacity-60"
                        >
                            <span class="material-symbols-outlined text-lg">flip_camera_ios</span>
                            Beralih Kamera
                        </button>
                    </div>

                    {{-- Informasi Privasi --}}
                    <div class="mt-4 flex items-start gap-3 rounded-xl bg-surface-container-low/70 px-4 py-3">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-xl text-secondary">
                            security
                        </span>
                        <p class="text-body-sm text-on-surface-variant">
                            <strong>Keamanan dan Privasi:</strong>
                            Kamera hanya digunakan untuk membaca QR Code melalui browser. Rekaman video tidak disimpan sebagai data inventaris.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Kolom Kanan --}}
            <section class="flex flex-col gap-6 lg:col-span-5">

                {{-- Pencarian Manual --}}
                <div class="flex flex-col gap-4 rounded-2xl bg-surface-container-lowest p-6 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary-container text-on-secondary-container">
                            <span class="material-symbols-outlined">keyboard</span>
                        </div>
                        <div>
                            <h2 class="text-headline-sm font-bold text-on-surface">
                                Cari Tanpa Kamera
                            </h2>
                            <p class="text-body-sm text-on-surface-variant">
                                Masukkan kode inventaris atau token QR.
                            </p>
                        </div>
                    </div>

                    <form id="manual-search-form" action="{{ route('staf.scan-qr.search') }}" method="POST" class="mt-1 flex flex-col gap-3">
                        @csrf

                        <label for="kode" class="text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">
                            Kode Inventaris / Tautan QR
                        </label>

                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-xl text-on-surface-variant">
                                tag
                            </span>

                            <input
                                type="text"
                                id="kode"
                                name="kode"
                                value="{{ old('kode') }}"
                                placeholder="Masukkan kode inventaris..."
                                required
                                class="w-full rounded-full bg-surface-container-low py-3.5 pl-12 pr-4 text-body-md text-on-surface outline-none transition placeholder:text-on-surface-variant/60 focus:bg-white focus:ring-2 focus:ring-secondary/30"
                            >
                        </div>

                        @error('kode')
                            <p class="text-sm text-error">{{ $message }}</p>
                        @enderror

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-primary-container px-6 py-3.5 text-label-lg font-bold text-on-primary-fixed shadow-sm transition hover:brightness-105 active:scale-[0.99]"
                        >
                            <span class="material-symbols-outlined text-xl">search</span>
                            Cari & Verifikasi Barang
                        </button>
                    </form>
                </div>

                {{-- Hasil Pencarian --}}
                <div class="rounded-2xl bg-surface-container-lowest p-6 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.06)]">

                    <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant/30 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-2xl text-secondary">
                                inventory
                            </span>
                            <h2 class="text-label-lg font-bold text-on-surface">
                                Hasil Pemindaian
                            </h2>
                        </div>

                        @isset($barang)
                            <span class="rounded-full bg-secondary-container/60 px-3 py-1 text-label-sm font-semibold text-on-secondary-container">
                                Terverifikasi
                            </span>
                        @else
                            <span class="rounded-full bg-surface-container-high px-3 py-1 text-label-sm font-semibold text-on-surface-variant">
                                Belum ada hasil
                            </span>
                        @endisset
                    </div>

                    @isset($barang)
                        {{-- Informasi Barang Dinamis --}}
                        <div class="flex flex-col gap-4">

                            <div class="flex flex-col items-center gap-4 rounded-xl bg-surface-container-low p-4 sm:flex-row sm:items-start">

                                <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-2 shadow-sm">
                                    @if ($barang->foto)
                                        <img
                                            src="{{ asset('storage/' . $barang->foto) }}"
                                            alt="{{ $barang->nama }}"
                                            class="h-full w-full rounded-lg object-contain"
                                        >
                                    @else
                                        <span class="material-symbols-outlined text-5xl text-outline">
                                            inventory_2
                                        </span>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1 text-center sm:text-left">
                                    <div class="mb-2 flex flex-wrap justify-center gap-2 sm:justify-start">
                                        <span class="rounded-full bg-surface-container-highest px-2 py-1 text-label-sm font-semibold text-on-surface-variant">
                                            {{ $barang->kategori?->nama ?? 'Tanpa Kategori' }}
                                        </span>

                                        <span class="rounded-full bg-secondary/10 px-2 py-1 text-label-sm font-semibold text-secondary">
                                            {{ $barang->jenis_penggunaan ?? '-' }}
                                        </span>
                                    </div>

                                    <h3 class="break-words text-headline-sm font-bold text-on-surface">
                                        {{ $barang->nama }}
                                    </h3>

                                    <p class="mt-1 break-all font-mono text-label-md text-on-surface-variant">
                                        {{ $barang->kode_inventaris }}
                                    </p>

                                    <p class="mt-2 flex items-center justify-center gap-1 text-body-sm text-on-surface-variant sm:justify-start">
                                        <span class="material-symbols-outlined text-base text-secondary">location_on</span>
                                        {{ $barang->lokasi_penempatan ?? 'Lokasi belum ditentukan' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Detail Barang --}}
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-label-sm text-on-surface-variant">Kondisi Barang</p>
                                    <p class="mt-1 text-label-lg font-bold text-on-surface">
                                        {{ $barang->kondisi ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-label-sm text-on-surface-variant">Jenis Penggunaan</p>
                                    <p class="mt-1 text-label-lg font-bold text-on-surface">
                                        {{ $barang->jenis_penggunaan ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Informasi PIC --}}
                            <div class="flex items-center gap-3 rounded-xl bg-surface-container-low/70 p-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary text-on-primary">
                                    @if ($barang->pic?->foto)
                                        <img
                                            src="{{ asset('storage/' . $barang->pic->foto) }}"
                                            alt="{{ $barang->pic->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    @else
                                        <span class="material-symbols-outlined">person</span>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="text-label-sm uppercase tracking-wider text-on-surface-variant">
                                        Penanggung Jawab (PIC)
                                    </p>
                                    <p class="truncate text-label-lg font-bold text-on-surface">
                                        {{ $barang->pic?->name ?? 'Belum ditentukan' }}
                                    </p>
                                    <p class="truncate text-body-sm text-on-surface-variant">
                                        {{ $barang->pic?->jabatan ?? 'Jabatan tidak tersedia' }}
                                    </p>
                                    <p class="truncate text-body-sm text-on-surface-variant">
                                        {{ $barang->pic?->unitKerja?->nama ?? 'Unit kerja tidak tersedia' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Tampilan Kosong --}}
                        <div class="flex flex-col items-center justify-center py-10 text-center">
                            <div class="mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-surface-container-low">
                                <span class="material-symbols-outlined text-4xl text-outline">
                                    qr_code_2
                                </span>
                            </div>

                            <h3 class="text-label-lg font-bold text-on-surface">
                                Belum Ada Barang Dipindai
                            </h3>

                            <p class="mt-2 max-w-xs text-body-sm text-on-surface-variant">
                                Hasil informasi barang akan ditampilkan di sini setelah QR Code berhasil dipindai atau kode inventaris ditemukan.
                            </p>
                        </div>
                    @endisset

                </div>
            </section>
        </div>

        {{-- Panduan Pemindaian --}}
        <section class="mt-10 rounded-2xl bg-surface-container-lowest p-6 shadow-[0_12px_32px_-4px_rgba(23,34,34,0.04)] md:p-8">

            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined">tips_and_updates</span>
                </div>
                <div>
                    <h2 class="text-headline-sm font-bold text-on-surface">
                        Panduan Pemindaian Cepat Unit Kerja
                    </h2>
                    <p class="text-body-sm text-on-surface-variant">
                        Langkah mudah untuk menemukan dan memverifikasi barang inventaris.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div class="flex items-start gap-4 rounded-xl bg-surface-container-low/70 p-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white font-bold text-secondary shadow-sm">
                        1
                    </div>
                    <div>
                        <h3 class="text-label-lg font-bold text-on-surface">
                            Bersihkan Label QR
                        </h3>
                        <p class="mt-1 text-body-sm text-on-surface-variant">
                            Pastikan stiker QR Code tidak tertutup debu, tidak rusak, dan mendapatkan pencahayaan yang cukup.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-xl bg-surface-container-low/70 p-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white font-bold text-secondary shadow-sm">
                        2
                    </div>
                    <div>
                        <h3 class="text-label-lg font-bold text-on-surface">
                            Pindai QR Code
                        </h3>
                        <p class="mt-1 text-body-sm text-on-surface-variant">
                            Arahkan kamera ke kode QR atau masukkan kode inventaris secara manual.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-xl bg-surface-container-low/70 p-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white font-bold text-secondary shadow-sm">
                        3
                    </div>
                    <div>
                        <h3 class="text-label-lg font-bold text-on-surface">
                            Periksa Informasi Barang
                        </h3>
                        <p class="mt-1 text-body-sm text-on-surface-variant">
                            Periksa kondisi, lokasi, dan informasi penanggung jawab barang yang ditemukan.
                        </p>
                    </div>
                </div>

            </div>
        </section>

    </div>
</main>
@endsection
