@extends('layouts.staff')

@section('title', 'Dashboard Staf - Inventra')

@section('content')
<main class="w-full pt-10 min-h-[calc(100vh-100px)]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10 py-4 sm:py-6 pb-24 lg:pb-12">

        {{-- Header --}}
        <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
            <div>
                <h1 class="font-headline-lg text-headline-lg lg:font-display-lg lg:text-display-lg text-on-surface tracking-tight">
                    Dashboard Staf
                </h1>

                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-1">
                    Ringkasan aset tanggung jawab Anda{{ $user->unitKerja ? ' dan ' . $user->unitKerja->nama : '' }} serta laporan penemuan terbaru.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('staf.barang-saya') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-surface-container-lowest text-on-surface font-label-lg text-label-lg font-bold shadow-sm hover:bg-surface-container-high transition-all"
                >
                    <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                    <span>Barang Saya</span>
                </a>

                <a
                    href="{{ route('staf.scan-qr') }}"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary-container text-on-primary-fixed font-label-lg text-label-lg font-bold shadow-sm hover:brightness-95 transition-all"
                >
                    <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                    <span>Scan QR Code</span>
                </a>
            </div>
        </section>

        {{-- Statistik Ringkas --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">
            <div class="bg-surface-container-lowest rounded-[28px] p-6 shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-secondary-container/40 text-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]">person_check</span>
                </div>
                <div class="mt-5">
                    <span class="font-label-md text-label-md text-tertiary">Barang Individu</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="font-display-lg text-display-lg font-bold text-on-surface">{{ $jumlahBarangIndividu }}</span>
                        <span class="font-label-sm text-label-sm text-tertiary font-semibold">Unit</span>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-[28px] p-6 shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-tertiary-container text-tertiary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]">group_work</span>
                </div>
                <div class="mt-5">
                    <span class="font-label-md text-label-md text-tertiary">Barang Bersama Unit</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="font-display-lg text-display-lg font-bold text-on-surface">{{ $jumlahBarangBersama }}</span>
                        <span class="font-label-sm text-label-sm text-tertiary font-semibold">Unit</span>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-[28px] p-6 shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-primary-container/60 text-on-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]">assignment_turned_in</span>
                </div>
                <div class="mt-5">
                    <span class="font-label-md text-label-md text-tertiary">Laporan Penemuan</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="font-display-lg text-display-lg font-bold text-on-surface">{{ $jumlahLaporanPenemuan }}</span>
                        <span class="font-label-sm text-label-sm text-tertiary font-semibold">Laporan</span>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-[28px] p-6 shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-error-container/60 text-error flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]">notifications_active</span>
                </div>
                <div class="mt-5">
                    <span class="font-label-md text-label-md text-tertiary">Notifikasi Belum Dibaca</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="font-display-lg text-display-lg font-bold text-on-surface">{{ $unreadNotifications }}</span>
                        <span class="font-label-sm text-label-sm text-tertiary font-semibold">Baru</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Aktivitas Laporan Penemuan Terbaru --}}
        <section class="bg-surface-container-lowest rounded-[28px] p-6 lg:p-8 shadow-sm">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">
                        Laporan Penemuan Terbaru
                    </h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        Terbatas pada barang individu tanggung jawab Anda dan barang bersama unit kerja Anda.
                    </p>
                </div>

                <a
                    href="{{ route('staf.laporan-penemuan') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-secondary hover:underline shrink-0"
                >
                    <span>Lihat Semua</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="flex flex-col gap-3">
                @forelse ($laporanTerbaru as $laporan)
                    <div class="rounded-2xl bg-surface-bright p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold bg-surface-container px-2.5 py-0.5 rounded-full text-on-surface">
                                    {{ $laporan->barang?->kode_inventaris ?? '-' }}
                                </span>
                                <span class="text-sm font-bold text-on-surface">
                                    {{ $laporan->barang?->nama ?? 'Barang' }}
                                </span>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-1">
                                Ditemukan oleh <strong class="text-on-surface">{{ $laporan->nama_penemu }}</strong> di <strong class="text-on-surface">{{ $laporan->lokasi_penemuan }}</strong>
                            </p>
                        </div>

                        <span class="text-xs text-on-surface-variant shrink-0">
                            {{ ($laporan->waktu_lapor ?? $laporan->created_at)?->format('d M Y, H:i') }}
                        </span>
                    </div>
                @empty
                    <div class="rounded-2xl bg-surface-bright p-8 text-center">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant">find_in_page</span>
                        <p class="text-sm font-semibold text-on-surface mt-2">
                            Belum ada laporan penemuan untuk aset Anda.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</main>
@endsection
